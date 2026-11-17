<?php

namespace App\Http\Controllers\member;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Loan;
use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\ProfitDistributionItem;

class MemberPortalController extends Controller
{
    private function member()
    {
        return Auth::guard('member')->user();
    }

    public function dashboard()
    {
        $member = $this->member();

        $totalDeposit = Transaction::where('member_id', $member->id)
            ->whereIn('type', ['deposit', 'monthly_savings'])
            ->where('status', 'paid')
            ->sum('amount');

        $totalWithdraw = Transaction::where('member_id', $member->id)
            ->where('type', 'withdraw')
            ->where('status', 'paid')
            ->sum('amount');

// ── Available Balance = Savings Balance - Total Admission Fee ──
        $totalAdmissionFee = Transaction::where('member_id', $member->id)
            ->where('type', 'admission_fee')
            ->where('status', 'paid')
            ->sum('amount');

        $availableBalance = $member->savings_balance - $totalAdmissionFee;


        $activeLoan = Loan::where('member_id', $member->id)
            ->where('status', 'active')
            ->first();

        $recentTransactions = Transaction::where('member_id', $member->id)
            ->latest('transaction_date')
            ->take(5)
            ->get();

        $notices = Notice::where('is_active', true)
            ->latest()
            ->take(3)
            ->get();

        $pendingCount = Transaction::where('member_id', $member->id)
            ->whereNotNull('requested_by')
            ->where('status', 'pending')
            ->count();

        // ── Bonus / Profit ──────────────────────────────────
        $totalBonus = ProfitDistributionItem::where('member_id', $member->id)
            ->whereHas('distribution', fn ($q) => $q->where('status', 'approved'))
            ->sum('total_profit');

        $latestBonus = ProfitDistributionItem::where('member_id', $member->id)
            ->whereHas('distribution', fn ($q) => $q->where('status', 'approved'))
            ->with('distribution')
            ->latest('id')
            ->first();

        return view('member.dashboard', compact(
            'member', 'totalDeposit', 'totalWithdraw',
            'activeLoan', 'recentTransactions', 'notices', 'pendingCount',
            'totalBonus', 'latestBonus','availableBalance'
        ));
    }
    public function profile()
    {
        return view('member.profile', ['member' => $this->member()]);
    }

    public function transactions(Request $request)
    {
        $member = Auth::guard('member')->user();

        $query = $member->transactions()->latest('transaction_date');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('from')) {
            $query->whereDate('transaction_date', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('transaction_date', '<=', $request->to);
        }

        $transactions = $query->paginate(15)->withQueryString();

        return view('member.transactions', compact('transactions'));
    }

    public function loans()
    {
        $loans = Loan::where('member_id', $this->member()->id)
            ->latest()
            ->get();

        return view('member.loans', compact('loans'));
    }

    public function notices()
    {
        $notices = Notice::where('is_active', true)
            ->latest()
            ->paginate(10);

        return view('member.notices', compact('notices'));
    }

    // ── Deposit/Withdraw Request Page ──────────────────────
// ── Deposit/Withdraw Request Page ──────────────────────
    public function requestPage()
    {
        $member = $this->member();

        $totalAdmissionFee = Transaction::where('member_id', $member->id)
            ->where('type', 'admission_fee')
            ->where('status', 'paid')
            ->sum('amount');

        $availableBalance = $member->savings_balance - $totalAdmissionFee;

        $pendingRequests = Transaction::where('member_id', $member->id)
            ->whereNotNull('requested_by')
            ->whereIn('status', ['pending', 'completed'])   // ← 'rejected' remove kora holo
            ->latest()
            ->paginate(10);

        return view('member.request', compact('member', 'pendingRequests', 'availableBalance'));
    }

    // ── Submit Deposit Request ─────────────────────────────
    public function requestDeposit(Request $request)
    {
        $request->validate([
            'amount'           => 'required|numeric|min:100',
            'payment_method'   => 'required|in:bkash,nagad,bank,cash',
            'transaction_date' => 'required|date|before_or_equal:today',
            'sender_number'    => 'required|string|max:20',
            'reference'        => 'nullable|string|max:100',
            'payment_proof'    => 'nullable|image|max:2048',
            'note'             => 'nullable|string|max:255',
        ], [
            'amount.required'                  => 'পরিমাণ দিন।',
            'amount.min'                       => 'সর্বনিম্ন ১০০ টাকা।',
            'payment_method.required'          => 'পেমেন্ট পদ্ধতি বেছে নিন।',
            'transaction_date.required'        => 'লেনদেনের তারিখ দিন।',
            'transaction_date.before_or_equal' => 'ভবিষ্যতের তারিখ দেওয়া যাবে না।',
            'sender_number.required'           => 'যে নম্বর থেকে পাঠিয়েছেন সেটি দিন।',
            'payment_proof.image'              => 'শুধু ছবি আপলোড করুন।',
            'payment_proof.max'                => 'ছবির সাইজ সর্বোচ্চ ২ MB।',
        ]);

        $member = $this->member();

        // Reference: user-provided অথবা sender number-এর শেষ ৩ digit দিয়ে auto-generate
        $reference = $request->filled('reference')
            ? $request->reference
            : 'TXN' . now()->format('Ymd') . '-' . substr($request->sender_number, -3);

        // Duplicate reference check (শুধু user-provided হলে)
        if ($request->filled('reference')) {
            $exists = Transaction::where('member_id', $member->id)
                ->where('reference', $reference)
                ->exists();

            if ($exists) {
                return back()->withErrors(['reference' => 'এই ট্রানজেকশন আইডি আগেই ব্যবহার হয়েছে।'])->withInput();
            }
        }

        $proofPath = null;
        if ($request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        Transaction::create([
            'member_id'        => $member->id,
            'type'             => 'deposit',
            'amount'           => $request->amount,
            'balance_after'    => $member->savings_balance,
            'status'           => 'pending',
            'payment_method'   => $request->payment_method,
            'reference'        => $reference,
            'payment_proof'    => $proofPath,
            'note'             => $request->sender_number . ($request->note ? ' | ' . $request->note : ''),
            'requested_by'     => $member->id,
            'transaction_date' => $request->transaction_date,
        ]);

        return back()->with('success', 'জমার অনুরোধ পাঠানো হয়েছে। অ্যাডমিন যাচাই করলে ব্যালেন্সে যোগ হবে।');
    }
    // ── Update Pending Request ──────────────────────────────
    public function requestUpdate(Request $request, Transaction $transaction)
    {
        $member = $this->member();

        // Ownership + status guard
        // NOTE: cast to (int) before comparing — on some live DB drivers,
        // Eloquent attributes for id/foreign-key columns can come back as
        // strings, which breaks strict (!==) comparison against an int
        // Auth user id even for the legitimate owner. This caused every
        // update request to be wrongly blocked with a 403 in production
        // while working fine locally.
        if ((int) $transaction->member_id !== (int) $member->id || (int) $transaction->requested_by !== (int) $member->id) {
            abort(403);
        }
        if ($transaction->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'এই অনুরোধ আর সম্পাদনাযোগ্য নয়। (Admin ইতিমধ্যে অ্যাকশন নিয়েছে)',
            ], 422);
        }

        if ($transaction->type === 'deposit') {
            $validated = $request->validate([
                'amount'           => 'required|numeric|min:100',
                'payment_method'   => 'required|in:bkash,nagad,bank,cash',
                'transaction_date' => 'required|date',
                'sender_number'    => 'nullable|string|max:20',
                'reference'        => 'nullable|string|max:100',
                'payment_proof'    => 'nullable|image|max:2048',
                'note'             => 'nullable|string|max:255',
            ], [
                'amount.required'         => 'পরিমাণ দিন।',
                'amount.min'              => 'সর্বনিম্ন ১০০ টাকা।',
                'payment_method.required' => 'পেমেন্ট পদ্ধতি বেছে নিন।',
                'transaction_date.required' => 'লেনদেনের তারিখ দিন।',
                'payment_proof.image'     => 'শুধু ছবি আপলোড করুন।',
                'payment_proof.max'       => 'ছবির সাইজ সর্বোচ্চ ২ MB।',
            ]);

            $senderNumber = $request->input('sender_number', '');

            $reference = $request->filled('reference')
                ? $request->reference
                : 'TXN' . now()->format('Ymd') . '-' . substr($senderNumber, -3);

            // reference বদলালে duplicate চেক
            if ($reference !== $transaction->reference) {
                $exists = Transaction::where('member_id', $member->id)
                    ->where('reference', $reference)
                    ->where('id', '!=', $transaction->id)
                    ->exists();

                if ($exists) {
                    return response()->json([
                        'success' => false,
                        'errors'  => ['reference' => ['এই ট্রানজেকশন আইডি আগেই ব্যবহার হয়েছে।']],
                    ], 422);
                }
            }

            $proofPath = $transaction->payment_proof;
            if ($request->hasFile('payment_proof')) {
                if ($proofPath) {
                    Storage::disk('public')->delete($proofPath);
                }
                $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
            }

            $transaction->update([
                'amount'           => $validated['amount'],
                'payment_method'   => $validated['payment_method'],
                'reference'        => $reference,
                'payment_proof'    => $proofPath,
                'note'             => $senderNumber . ($request->note ? ' | ' . $request->note : ''),
                'transaction_date' => $validated['transaction_date'],
            ]);

        } else {
            // withdraw
            $totalAdmissionFee = Transaction::where('member_id', $member->id)
                ->where('type', 'admission_fee')
                ->where('status', 'paid')
                ->sum('amount');

            $availableBalance = $member->savings_balance - $totalAdmissionFee;

            $validated = $request->validate([
                'amount'         => 'required|numeric|min:100|max:' . $availableBalance,
                'payment_method' => 'required|in:bkash,nagad,bank',
                'reference'      => 'required|string|max:100',
                'note'           => 'nullable|string|max:255',
            ], [
                'amount.required'         => 'পরিমাণ দিন।',
                'amount.min'              => 'সর্বনিম্ন ১০০ টাকা।',
                'amount.max'              => 'উত্তোলনযোগ্য ব্যালেন্সের বেশি উত্তোলন করা যাবে না।',
                'payment_method.required' => 'পেমেন্ট পদ্ধতি বেছে নিন।',
                'reference.required'      => 'আপনার bKash/Nagad/Bank নম্বর দিন।',
            ]);

            $transaction->update($validated);
        }

        return response()->json([
            'success' => true,
            'message' => 'অনুরোধ সফলভাবে আপডেট হয়েছে।',
        ]);
    }

    // ── Submit Withdraw Request ────────────────────────────
    public function requestWithdraw(Request $request)
    {
        $member = $this->member();

        $totalAdmissionFee = Transaction::where('member_id', $member->id)
            ->where('type', 'admission_fee')
            ->where('status', 'paid')
            ->sum('amount');

        $availableBalance = $member->savings_balance - $totalAdmissionFee;

        $request->validate([
            'amount'         => 'required|numeric|min:100|max:' . $availableBalance,
            'payment_method' => 'required|in:bkash,nagad,bank',
            'reference'      => 'required|string|max:100',
            'note'           => 'nullable|string|max:255',
        ], [
            'amount.required'         => 'পরিমাণ দিন।',
            'amount.min'              => 'সর্বনিম্ন ১০০ টাকা।',
            'amount.max'              => 'উত্তোলনযোগ্য ব্যালেন্সের বেশি উত্তোলন করা যাবে না।',
            'payment_method.required' => 'পেমেন্ট পদ্ধতি বেছে নিন।',
            'reference.required'      => 'আপনার bKash/Nagad/Bank নম্বর দিন।',
        ]);

        Transaction::create([
            'member_id'        => $member->id,
            'type'             => 'withdraw',
            'amount'           => $request->amount,
            'balance_after'    => $member->savings_balance,
            'status'           => 'pending',
            'payment_method'   => $request->payment_method,
            'reference'        => $request->reference,
            'note'             => $request->note,
            'requested_by'     => $member->id,
            'transaction_date' => now()->toDateString(),
        ]);

        return back()->with('success', 'উত্তোলনের অনুরোধ পাঠানো হয়েছে। অ্যাডমিন অনুমোদন করলে টাকা পাঠানো হবে।');
    }

    public function changePasswordForm()
    {
        return view('member.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed',
        ], [
            'current_password.required' => 'বর্তমান পাসওয়ার্ড দিন।',
            'password.required'         => 'নতুন পাসওয়ার্ড দিন।',
            'password.min'              => 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষর হতে হবে।',
            'password.confirmed'        => 'পাসওয়ার্ড মিলছে না।',
        ]);

        $member = $this->member();

        if (!Hash::check($request->current_password, $member->password)) {
            return back()->withErrors(['current_password' => 'বর্তমান পাসওয়ার্ড সঠিক নয়।']);
        }

        $member->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'পাসওয়ার্ড সফলভাবে পরিবর্তন হয়েছে।');
    }
    public function documents()
    {
        $documents = \App\Models\Document::where('is_active', true)
            ->latest()
            ->paginate(10);

        return view('member.documents', compact('documents'));
    }
    public function previewDocument(\App\Models\Document $document)
    {
        if (! $document->is_active) {
            abort(404);
        }

        $fullPath = \Illuminate\Support\Facades\Storage::disk('public')->path($document->file_path);

        if (! file_exists($fullPath)) {
            abort(404, 'ফাইল খুঁজে পাওয়া যায়নি।');
        }

        return response()->file($fullPath, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $document->file_name . '"',
        ]);
    }


    public function downloadDocument(\App\Models\Document $document)
    {
        if (! $document->is_active) {
            abort(404);
        }

        $fullPath = \Illuminate\Support\Facades\Storage::disk('public')->path($document->file_path);

        if (! file_exists($fullPath)) {
            abort(404, 'ফাইল খুঁজে পাওয়া যায়নি।');
        }

        return response()->download($fullPath, $document->file_name);
    }

}
