<?php

namespace App\Http\Controllers\member;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\ProfitDistributionItem;
use App\Models\Setting;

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
            ->whereIn('status', ['active', 'overdue'])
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
            ->sum('total_profit')
            + Transaction::where('member_id', $member->id)->where('type', 'referral_bonus')->where('status', 'paid')->sum('amount');

        $latestBonus = ProfitDistributionItem::where('member_id', $member->id)
            ->whereHas('distribution', fn ($q) => $q->where('status', 'approved'))
            ->with('distribution')
            ->latest('id')
            ->first();

        $referralBonusQuery = Transaction::where('member_id', $member->id)
            ->where('type', 'referral_bonus')
            ->where('status', 'paid');
        $referralBonusTotal = (clone $referralBonusQuery)->sum('amount');
        $latestReferralBonus = (clone $referralBonusQuery)
            ->with('loan.member')
            ->latest('transaction_date')
            ->latest('id')
            ->first();
        $latestReferralLoan = $latestReferralBonus
            ? ($latestReferralBonus->loan ?: Loan::with('member')->where('referral_transaction_id', $latestReferralBonus->id)->first())
            : null;

        return view('member.dashboard', compact(
            'member', 'totalDeposit', 'totalWithdraw',
            'activeLoan', 'recentTransactions', 'notices', 'pendingCount',
            'totalBonus', 'latestBonus', 'referralBonusTotal', 'latestReferralBonus', 'latestReferralLoan', 'availableBalance'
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

    public function transactionReceipt(Transaction $transaction)
    {
        abort_unless((int) $transaction->member_id === (int) $this->member()->id, 404);
        if (!$transaction->receipt_number) {
            $transaction->receipt_number = Loan::generateReceiptNumber();
            $transaction->save();
        }
        $transaction->load('loan.referrer', 'approver', 'creator');

        return view('backend.transactions.receipt', [
            'transaction' => $transaction,
            'memberPortalReceipt' => true,
            'memberReceiptBackUrl' => route('member.transactions'),
            'memberReceiptBackLabel' => session('lang', 'bn') === 'en' ? 'Transaction history' : 'লেনদেনের ইতিহাস',
        ]);
    }

    public function loans()
    {
        $loans = Loan::with(['disbursementTransaction', 'referrer'])
            ->where('member_id', $this->member()->id)
            ->latest()
            ->get();

        return view('member.loans', compact('loans'));
    }

    public function loanApplication()
    {
        $member = $this->member();
        $termRates = Setting::loanTermRates('member');
        $referralBonusRate = (float) Setting::get('loan_referral_bonus_rate', '2');
        $referrers = Member::active()->where('id', '!=', $member->id)->orderBy('name')->get(['id', 'member_id', 'name', 'name_bn']);

        return view('member.loan-application', compact('termRates', 'referrers', 'referralBonusRate'));
    }

    public function submitLoanApplication(Request $request)
    {
        $validated = $request->validate([
            'principal_amount' => 'required|numeric|min:100|max:100000000',
            'duration_months' => ['required', 'integer', Rule::in(array_keys(Setting::loanTermRates('member')))],
            'purpose' => 'required|string|max:200',
            'referrer_member_id' => 'nullable|integer|exists:members,id',
            'guarantor_name' => 'nullable|string|max:100',
            'guarantor_phone' => 'nullable|string|max:15',
        ], [
            'principal_amount.required' => 'লোনের পরিমাণ লিখুন।',
            'principal_amount.min' => 'সর্বনিম্ন ১০০ টাকা আবেদন করা যাবে।',
            'duration_months.required' => 'লোনের মেয়াদ নির্বাচন করুন।',
            'purpose.required' => 'লোন নেওয়ার কারণ লিখুন।',
        ]);

        $member = $this->member();
        if (!empty($validated['referrer_member_id']) && (int) $validated['referrer_member_id'] === (int) $member->id) {
            return back()->withErrors(['referrer_member_id' => 'নিজেকে রেফারেন্স সদস্য হিসেবে নির্বাচন করা যাবে না।'])->withInput();
        }
        $interestRate = Setting::loanTermRate('member', (int) $validated['duration_months']);
        abort_if($interestRate === null, 422, 'এই মেয়াদের মুনাফার হার নির্ধারিত নেই।');
        $calc = Loan::calculateInstallmentForTerm(
            (float) $validated['principal_amount'],
            $interestRate,
            (int) $validated['duration_months']
        );
        $disburseDate = now()->toDateString();
        $loan = Loan::create([
            'member_id' => $member->id,
            'borrower_type' => 'member',
            'principal_amount' => $validated['principal_amount'],
            'interest_rate' => $interestRate,
            'profit_rate_basis' => 'term',
            'referrer_member_id' => $validated['referrer_member_id'] ?? null,
            'referral_bonus_rate' => !empty($validated['referrer_member_id'])
                ? (float) Setting::get('loan_referral_bonus_rate', '2')
                : 0,
            'duration_months' => $validated['duration_months'],
            'monthly_installment' => $calc['monthly_installment'],
            'total_payable' => $calc['total_payable'],
            'paid_amount' => 0,
            'remaining_amount' => $calc['total_payable'],
            'status' => 'pending',
            'disburse_date' => $disburseDate,
            'due_date' => now()->addMonths((int) $validated['duration_months'])->toDateString(),
            'purpose' => $validated['purpose'],
            'guarantor_name' => $validated['guarantor_name'] ?? null,
            'guarantor_phone' => $validated['guarantor_phone'] ?? null,
        ]);

        return redirect()->route('member.loans.receipt', $loan)
            ->with('success', 'আপনার লোন আবেদন জমা হয়েছে। অনুমোদন হলে বিতরণ রসিদ তৈরি হবে।');
    }

    public function loanReceipt(Loan $loan)
    {
        abort_unless((int) $loan->member_id === (int) $this->member()->id, 404);
        $loan->load('disbursementTransaction', 'referrer');
        if (in_array($loan->status, ['active', 'overdue', 'completed'], true)
            && !$loan->disbursementTransaction?->receipt_number
            && !$loan->receipt_number) {
            $loan->receipt_number = Loan::generateReceiptNumber();
            $loan->save();
        }

        if (in_array($loan->status, ['active', 'overdue', 'completed'], true)) {
            $transaction = $loan->disbursementTransaction;
            if ($transaction) {
                $transaction->load('member', 'loan.referrer', 'creator', 'approver');
            } else {
                $transaction = new Transaction([
                    'member_id' => $loan->member_id,
                    'loan_id' => $loan->id,
                    'txn_id' => 'LOAN-' . $loan->loan_id,
                    'type' => 'loan_disburse',
                    'amount' => $loan->principal_amount,
                    'status' => 'paid',
                    'payment_method' => 'cash',
                    'note' => 'ঋণ বিতরণ — ' . $loan->loan_id,
                    'transaction_date' => $loan->disburse_date,
                    'receipt_number' => $loan->receipt_number,
                    'approved_by' => $loan->approved_by,
                    'approved_at' => $loan->approved_date,
                ]);
                $transaction->created_at = $loan->created_at;
                $transaction->setRelation('loan', $loan);
                $transaction->setRelation('member', $loan->member);
                $transaction->setRelation('approver', $loan->approvedBy);
            }

            return view('backend.transactions.receipt', [
                'transaction' => $transaction,
                'memberPortalReceipt' => true,
                'memberReceiptBackUrl' => route('member.loans'),
                'memberReceiptBackLabel' => session('lang', 'bn') === 'en' ? 'My loans' : 'আমার লোন',
            ]);
        }

        return view('member.loan-receipt', compact('loan'));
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
            ->where('requested_by', $member->id)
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

        $transaction = Transaction::create([
            'member_id'        => $member->id,
            'type'             => 'deposit',
            'amount'           => $request->amount,
            'balance_after'    => null,
            'status'           => 'pending',
            'payment_method'   => $request->payment_method,
            'reference'        => $reference,
            'payment_proof'    => $proofPath,
            'note'             => $request->sender_number . ($request->note ? ' | ' . $request->note : ''),
            'requested_by'     => $member->id,
            'transaction_date' => $request->transaction_date,
            'receipt_number'   => Loan::generateReceiptNumber(),
        ]);

        return redirect()->route('member.transactions.receipt', $transaction)
            ->with('success', 'জমার অনুরোধ জমা হয়েছে। যাচাইয়ের পর এটি চূড়ান্ত রসিদ হবে।');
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
            'balance_after'    => null,
            'status'           => 'pending',
            'payment_method'   => $request->payment_method,
            'reference'        => $request->reference,
            'note'             => $request->note,
            'requested_by'     => $member->id,
            'transaction_date' => now()->toDateString(),
            'receipt_number'   => Loan::generateReceiptNumber(),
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
