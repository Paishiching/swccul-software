<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Transaction;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with(['member', 'disbursementTransaction']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('member', fn($m) => $m->search($request->search))
                    ->orWhere('loan_id', 'like', "%{$request->search}%")
                    ->orWhere('external_name', 'like', "%{$request->search}%")
                    ->orWhere('external_phone', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $loans = $query->latest()->paginate(15)->withQueryString();
        $totalActiveDue = Loan::active()->sum('remaining_amount');

        $totalDueProfit = Loan::whereIn('status', ['active', 'overdue'])
            ->get()
            ->sum(function ($loan) {
                $totalInterest  = $loan->total_payable - $loan->principal_amount;
                $collectedRatio = $loan->total_payable > 0 ? $loan->paid_amount / $loan->total_payable : 0;
                $collectedInterest = $totalInterest * $collectedRatio;
                return $totalInterest - $collectedInterest;
            });

        $summary = [
            'total_active'         => $totalActiveDue,
            'total_overdue'        => Loan::overdue()->count(),
            'total_disbursed'      => Loan::whereIn('status', ['active', 'overdue', 'completed'])->sum('principal_amount'),
            'total_profit'         => Loan::where('status', 'completed')
                ->get()
                ->sum(fn($loan) => $loan->total_payable - $loan->principal_amount),
            'total_due_profit'     => $totalDueProfit,
            'total_due_principal'  => $totalActiveDue - $totalDueProfit,
            'total_pending_count'  => Loan::where('status', 'pending')->count(),
            'total_pending_amount' => Loan::where('status', 'pending')->sum('principal_amount'),
            'total_collected'      => Loan::whereIn('status', ['active', 'overdue', 'completed'])->sum('paid_amount'),
        ];

        return view('backend.loans.index', compact('loans', 'summary'));
    }
    public function create()
    {
        $members = Member::active()->orderBy('name')->get(['id', 'member_id', 'name', 'name_bn']);
        $referrers = $members;
        $memberProfitRate = Setting::get('member_loan_profit_rate', Setting::get('default_interest_rate', '10'));
        $externalProfitRate = Setting::get('external_loan_profit_rate', Setting::get('default_interest_rate', '10'));
        $referralBonusRate = Setting::get('loan_referral_bonus_rate', '2');
        return view('backend.loans.create', compact('members', 'referrers', 'memberProfitRate', 'externalProfitRate', 'referralBonusRate'));
    }

    // ── Store ──────────────────────────────────────────────
    public function store(Request $request)
    {
        $borrowerType = $request->input('borrower_type', 'member');

        // Dynamic validation rules
        $rules = [
            'borrower_type'    => 'required|in:member,external',
            'principal_amount' => 'required|numeric|min:100',
            'interest_rate'    => 'required|numeric|min:0|max:50',
            'referrer_member_id' => 'nullable|integer|exists:members,id',
            'referral_bonus_rate' => 'nullable|numeric|min:0|max:100',
            'duration_months'  => 'required|integer|min:1|max:120',
            'disburse_date'    => 'required|date',
            'purpose'          => 'nullable|string|max:200',
            'guarantor_name'   => 'nullable|string|max:100',
            'guarantor_phone'  => 'nullable|string|max:15',
            'remarks'          => 'nullable|string|max:500',
            'identity_document_type' => 'nullable|in:nid,birth_certificate,other',
            'identity_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ];
        if ($borrowerType === 'member') {
            $rules['member_id'] = 'required|exists:members,id';
        } else {
            $rules['external_name']    = 'required|string|max:100';
            $rules['external_phone']   = 'required|string|max:15';
            $rules['external_nid']     = 'nullable|string|max:20';
            $rules['external_address'] = 'nullable|string|max:300';
        }

        $validated = $request->validate($rules);

        // ── NOTE: "এক সদস্যের একটাই active loan থাকতে পারবে" — এই restriction
        // ইচ্ছাকৃতভাবে সরিয়ে দেওয়া হয়েছে। এখন একজন সদস্য একাধিক (2, 3...) active
        // loan একসাথে নিতে পারবে, এমনকি একই amount দিয়েও।

        // Calculate installment
        $calc = Loan::calculateInstallment(
            (float) $validated['principal_amount'],
            (float) $validated['interest_rate'],
            (int) $validated['duration_months']
        );
        $due = \Carbon\Carbon::parse($validated['disburse_date'])
            ->addMonths((int) $validated['duration_months']);


        unset($validated['identity_document']);
        if ($request->hasFile('identity_document')) {
            $validated['identity_document_path'] = $request->file('identity_document')->store('loans/identity-documents', 'local');
        }
        Loan::create(array_merge($validated, [
            'monthly_installment' => $calc['monthly_installment'],
            'total_payable'       => $calc['total_payable'],
            'remaining_amount'    => $calc['total_payable'],
            'paid_amount'         => 0,
            'status'              => 'pending',
            'due_date'            => $due->toDateString(),
        ]));

        return redirect()
            ->route('backend.loans.index')
            ->with('success', 'ঋণ আবেদন সফলভাবে জমা হয়েছে।');
    }

    public function show(Loan $loan)
    {
        $loan->load('member', 'approvedBy', 'installments');
        $transactions = Transaction::whereIn('type', ['loan_installment', 'loan_disburse'])
            ->where(function ($query) use ($loan) {
                $query->where('loan_id', $loan->id)
                    ->orWhere(function ($legacy) use ($loan) {
                        $legacy->where('note', 'like', '%' . $loan->loan_id . '%');
                        if ($loan->member_id) {
                            $legacy->where('member_id', $loan->member_id);
                        }
                    });
            })
            ->latest('transaction_date')
            ->get();

        return view('backend.loans.show', compact('loan', 'transactions'));
    }

    public function identityDocument(Loan $loan)
    {
        abort_unless($loan->identity_document_path && Storage::disk('local')->exists($loan->identity_document_path), 404);

        return response()->file(Storage::disk('local')->path($loan->identity_document_path), [
            'Content-Disposition' => 'inline',
        ]);
    }

    public function identityDocumentBack(Loan $loan)
    {
        abort_unless($loan->identity_document_back_path && Storage::disk('local')->exists($loan->identity_document_back_path), 404);

        return response()->file(Storage::disk('local')->path($loan->identity_document_back_path), [
            'Content-Disposition' => 'inline',
        ]);
    }

    public function applicantPhoto(Loan $loan)
    {
        abort_unless($loan->applicant_photo_path && Storage::disk('local')->exists($loan->applicant_photo_path), 404);

        return response()->file(Storage::disk('local')->path($loan->applicant_photo_path));
    }

    public function edit(Loan $loan)
    {
        $members = Member::active()->orderBy('name')->get(['id', 'member_id', 'name', 'name_bn']);
        $referrers = $members;
        return view('backend.loans.edit', compact('loan', 'members', 'referrers'));
    }

    public function update(Request $request, Loan $loan)
    {
        $borrowerType = $request->input('borrower_type', $loan->borrower_type);

        $rules = [
            'borrower_type'    => 'required|in:member,external',
            'principal_amount' => 'required|numeric|min:100',
            'interest_rate'    => 'required|numeric|min:0|max:50',
            'referrer_member_id' => 'nullable|integer|exists:members,id',
            'referral_bonus_rate' => 'nullable|numeric|min:0|max:100',
            'duration_months'  => 'required|integer|min:1|max:120',
            'disburse_date'    => 'required|date',
            'purpose'          => 'nullable|string|max:200',
            'guarantor_name'   => 'nullable|string|max:100',
            'guarantor_phone'  => 'nullable|string|max:15',
            'remarks'          => 'nullable|string|max:500',
            'identity_document_type' => 'nullable|in:nid,birth_certificate,other',
            'identity_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'penalty_rate'     => 'nullable|numeric|min:0|max:10',
        ];

        if ($borrowerType === 'member') {
            $rules['member_id'] = 'required|exists:members,id';
        } else {
            $rules['external_name']    = 'required|string|max:100';
            $rules['external_phone']   = 'required|string|max:15';
            $rules['external_nid']     = 'nullable|string|max:20';
            $rules['external_address'] = 'nullable|string|max:300';
        }

        $validated = $request->validate($rules);

        // Keep the original calculation basis when an existing loan is edited.
        $calc = $loan->profit_rate_basis === 'term'
            ? Loan::calculateInstallmentForTerm((float) $validated['principal_amount'], (float) $validated['interest_rate'], (int) $validated['duration_months'])
            : Loan::calculateInstallment((float) $validated['principal_amount'], (float) $validated['interest_rate'], (int) $validated['duration_months']);
        $due = \Carbon\Carbon::parse($validated['disburse_date'])
            ->addMonths((int) $validated['duration_months']);

        // borrower_type সদস্য হলে external ফিল্ড ফাঁকা করে দিন, আর উল্টোটা
        if ($borrowerType === 'member') {
            $validated['external_name']    = null;
            $validated['external_phone']   = null;
            $validated['external_nid']     = null;
            $validated['external_address'] = null;
        } else {
            $validated['member_id'] = null;
        }

        unset($validated['identity_document']);
        if ($request->hasFile('identity_document')) {
            if ($loan->identity_document_path) {
                Storage::disk('local')->delete($loan->identity_document_path);
            }
            $validated['identity_document_path'] = $request->file('identity_document')->store('loans/identity-documents', 'local');
        }

        $validated['monthly_installment'] = $calc['monthly_installment'];
        $validated['total_payable']       = $calc['total_payable'];
        $validated['due_date']            = $due->toDateString();

        // যেসব লোন এখনো pending, শুধু সেগুলোর ক্ষেত্রে remaining_amount রিসেট করুন
        // (active/overdue লোনে remaining_amount ইতিমধ্যে paid_amount এর উপর নির্ভরশীল, তাই ছোঁয়া হচ্ছে না)
        if ($loan->status === 'pending') {
            $validated['remaining_amount'] = $calc['total_payable'];
        }

        $loan->update($validated);

        return redirect()->route('backend.loans.index')
            ->with('success', 'ঋণের তথ্য সফলভাবে আপডেট হয়েছে।');
    }
    // ── Approve ────────────────────────────────────────────
    public function approve(Loan $loan)
    {
        $user = auth()->user();
        abort_unless($user && ($user->hasRole('super-admin') || $user->can('backend.loans.approve')), 403,
            'শুধুমাত্র সুপারঅ্যাডমিন বা অনুমোদিত কমিটি সদস্য লোন অনুমোদন করতে পারবেন।');

        if ($loan->status !== 'pending') {
            return back()->with('error', 'এই ঋণ অনুমোদনযোগ্য নয়।');
        }

        DB::transaction(function () use ($loan) {
            $loan = Loan::whereKey($loan->id)->lockForUpdate()->firstOrFail();
            if ($loan->status !== 'pending') {
                return;
            }
            $bonus = $loan->referrer_member_id
                ? round((($loan->total_payable - $loan->principal_amount) * (float) $loan->referral_bonus_rate) / 100, 2)
                : 0;
            $loan->update([
                'status'        => 'active',
                'approved_date' => now()->toDateString(),
                'approved_by'   => auth()->id(),
                'receipt_number' => Loan::generateReceiptNumber(),
                'referral_bonus_amount' => $bonus,
            ]);
            if ($bonus > 0 && $loan->referrer_member_id && !$loan->referral_transaction_id) {
                $referrer = Member::whereKey($loan->referrer_member_id)->lockForUpdate()->first();
                if ($referrer) {
                    $referrer->increment('savings_balance', $bonus);
                    $bonusTransaction = Transaction::create([
                        'member_id' => $referrer->id,
                        'loan_id' => $loan->id,
                        'receipt_number' => Loan::generateReceiptNumber(),
                        'type' => 'referral_bonus',
                        'amount' => $bonus,
                        'balance_after' => $referrer->fresh()->savings_balance,
                        'status' => 'paid',
                        'payment_method' => 'cash',
                        'note' => "রেফারেল বোনাস — {$loan->loan_id} ({$loan->referral_bonus_rate}%)",
                        'created_by' => auth()->id(),
                        'approved_by' => auth()->id(),
                        'approved_at' => now(),
                        'transaction_date' => now()->toDateString(),
                    ]);
                    $loan->update(['referral_transaction_id' => $bonusTransaction->id]);
                }
            }
            if ($loan->borrower_type === 'member' && $loan->member) {
                try {
                    $loan->member->notify(new \App\Notifications\LoanApprovedNotification($loan));
                } catch (\Throwable $e) {
                    \Log::error('Loan approval notification failed', [
                        'loan_id' => $loan->id,
                        'error'   => $e->getMessage(),
                    ]);
                }
            }

            $loan->generateInstallments(); // ← নতুন লাইন

            Transaction::create([
                'member_id'        => $loan->borrower_type === 'member' ? $loan->member_id : null,
                'loan_id'          => $loan->id,
                'type'             => 'loan_disburse',
                'amount'           => $loan->principal_amount,
                'balance_after'    => $loan->borrower_type === 'member' ? optional($loan->member)->savings_balance : null,
                'status'           => 'paid',
                'payment_method'   => 'cash',
                'note'             => "ঋণ বিতরণ — {$loan->loan_id}" . ($loan->borrower_type === 'external' ? " ({$loan->external_name})" : ''),
                'created_by'       => auth()->id(),
                'approved_by'      => auth()->id(),
                'approved_at'      => now(),
                'transaction_date' => $loan->disburse_date,
                'receipt_number'   => Loan::generateReceiptNumber(),
            ]);
        });

        return back()->with('success', "ঋণ {$loan->loan_id} অনুমোদিত ও বিতরণ হয়েছে।");
    }

    // ── Reject ─────────────────────────────────────────────
    public function reject(Request $request, Loan $loan)
    {
        $user = auth()->user();
        abort_unless($user && ($user->hasRole('super-admin') || $user->can('backend.loans.reject')), 403,
            'শুধুমাত্র সুপারঅ্যাডমিন বা অনুমোদিত কমিটি সদস্য লোন প্রত্যাখ্যান করতে পারবেন।');

        $request->validate(['remarks' => 'required|string|max:500']);

        DB::transaction(function () use ($request, $loan) {
            $lockedLoan = Loan::whereKey($loan->id)->lockForUpdate()->firstOrFail();
            if ($lockedLoan->status !== 'pending') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'loan' => 'এই ঋণ আবেদন ইতিমধ্যে প্রক্রিয়া করা হয়েছে।',
                ]);
            }
            $lockedLoan->update([
                'status'  => 'rejected',
                'remarks' => $request->remarks,
            ]);
        });

        return back()->with('success', 'ঋণ আবেদন প্রত্যাখ্যান করা হয়েছে।');
    }

    // ── Delete ─────────────────────────────────────────────
    public function destroy(Loan $loan)
    {
        $user = auth()->user();
        abort_unless($user && ($user->hasRole('super-admin') || $user->can('backend.loans.approve') || $user->can('backend.loans.reject')), 403,
            'শুধুমাত্র সুপারঅ্যাডমিন বা অনুমোদিত কমিটি সদস্য ঋণ মুছে ফেলতে পারবেন।');

        if ((float) $loan->paid_amount > 0 || $loan->disbursementTransaction()->exists()) {
            return back()->with('error', 'এই ঋণে বিতরণ/পেমেন্ট হয়েছে, তাই মুছে ফেলা যাবে না।');
        }

        $loanId = $loan->loan_id;

        DB::transaction(function () use ($loan) {
            $paths = array_filter([
                $loan->identity_document_path,
                $loan->identity_document_back_path,
                $loan->applicant_photo_path,
            ]);
            if ($paths) {
                Storage::disk('local')->delete($paths);
            }

            $loan->installments()->delete();
            $loan->delete();
        });

        return redirect()->route('backend.loans.index')
            ->with('success', "ঋণ {$loanId} মুছে ফেলা হয়েছে।");
    }

    // ── Calculate (AJAX) ───────────────────────────────────
    public function calculate(Request $request)
    {
        $request->validate([
            'principal' => 'required|numeric|min:1',
            'rate'      => 'required|numeric|min:0',
            'months'    => 'required|integer|min:1',
        ]);

        return response()->json(
            Loan::calculateInstallment($request->principal, $request->rate, $request->months)
        );
    }


    public function installments(Request $request)
    {
        $query = Loan::with('member')->whereIn('status', ['active', 'overdue']);

        $loans = $query->latest()->paginate(20)->withQueryString();

        $summary = [
            'total_loans'     => Loan::whereIn('status', ['active', 'overdue'])->count(),
            'paid_this_month' => Transaction::where('type', 'loan_installment')
                ->whereMonth('transaction_date', now()->month)->count(),
            'due_this_month'  => Loan::whereIn('status', ['active', 'overdue'])
                ->whereMonth('due_date', now()->month)->count(),
            'overdue_count'   => Loan::overdue()->count(),
        ];

        return view('backend.loans.installments', compact('loans', 'summary'));
    }

    public function collect()
    {
        $loans = Loan::with('member')
            ->whereIn('status', ['active', 'overdue'])
            ->where('remaining_amount', '>', 0)
            ->orderBy('loan_id')
            ->get();

        return view('backend.loans.collect', compact('loans'));
    }



    public function interest()
    {
        $loans = Loan::with('member')->whereIn('status', ['active', 'overdue'])->get();

        $totalInterest = $loans->sum(fn($l) => $l->total_payable - $l->principal_amount);
        $collectedInterest = $loans->sum(function($l) {
            $ratio = $l->total_payable > 0 ? $l->paid_amount / $l->total_payable : 0;
            return ($l->total_payable - $l->principal_amount) * $ratio;
        });

        $summary = [
            'total_principal'    => $loans->sum('principal_amount'),
            'total_interest'     => $totalInterest,
            'collected_interest' => round($collectedInterest, 2),
            'avg_rate'           => $loans->count() ? $loans->avg('interest_rate') : 0,
        ];

        return view('backend.loans.interest', compact('loans', 'summary'));
    }

    // ── Due List (সব বকেয়া ঋণগ্রহীতার নাম ও পরিমাণ) ──────────
    public function dueList()
    {
        $loans = Loan::with('member')
            ->whereIn('status', ['active', 'overdue'])
            ->where('remaining_amount', '>', 0)
            ->orderByDesc('remaining_amount')
            ->get();

        $grouped = $loans->groupBy('borrower_name')->map(function ($items, $name) {
            $dueProfit = $items->sum(function ($loan) {
                $totalInterest  = $loan->total_payable - $loan->principal_amount;
                $collectedRatio = $loan->total_payable > 0 ? $loan->paid_amount / $loan->total_payable : 0;
                $collectedInterest = $totalInterest * $collectedRatio;
                return $totalInterest - $collectedInterest;
            });

            $totalDue = $items->sum('remaining_amount');
            return [
                'name'          => $name,
                'loan_ids'      => $items->pluck('loan_id')->implode(', '),
                'loan_count'    => $items->count(),
                'total_due'     => $totalDue,
                'due_profit'    => $dueProfit,
                'due_principal' => $totalDue - $dueProfit,
                'phone'         => $items->first()->borrower_type === 'member'
                    ? optional($items->first()->member)->phone
                    : $items->first()->external_phone,
                'borrower_type' => $items->first()->borrower_type,
                'loans'         => $items,
            ];
        })->sortByDesc('total_due')->values();

        $summary = [
            'total_borrowers'   => $grouped->count(),
            'total_loans'       => $loans->count(),
            'total_due'         => $loans->sum('remaining_amount'),
            'total_due_profit'  => $grouped->sum('due_profit'),
            'total_due_principal' => $grouped->sum('due_principal'),
        ];

        return view('backend.loans.due-list', compact('grouped', 'summary'));
    }
    public function pay(Request $request)
    {
        $user = auth()->user();
        abort_unless($user && ($user->hasRole('super-admin') || $user->can('backend.loans.pay')), 403,
            'আপনার লোন আদায়ের অনুরোধ তৈরির অনুমতি নেই।');

        $request->validate([
            'loan_id'        => 'required|exists:loans,id',
            'collection_type' => 'required|in:loan_repayment,loan_penalty',
            'amount'         => 'required|numeric|min:1',
            'payment_date'   => 'required|date',
            'payment_method' => 'required|in:cash,bkash,bank,other',
            'note'           => 'nullable|string|max:500',
        ]);

        $transaction = DB::transaction(function () use ($request) {
            $loan = Loan::whereKey($request->loan_id)->lockForUpdate()->firstOrFail();
            if (!in_array($loan->status, ['active', 'overdue'], true)) {
                throw \Illuminate\Validation\ValidationException::withMessages(['loan_id' => 'এই লোনে এখন টাকা নেওয়া যাবে না।']);
            }
            if ($request->collection_type === 'loan_repayment' && (float) $request->amount > (float) $loan->remaining_amount) {
                throw \Illuminate\Validation\ValidationException::withMessages(['amount' => 'জমার অঙ্ক লোনের বকেয়ার চেয়ে বেশি হতে পারবে না।']);
            }

            $isPenalty = $request->collection_type === 'loan_penalty';
            $note = $isPenalty ? "লোন জরিমানা — {$loan->loan_id}" : "লোন কিস্তি/বকেয়া পরিশোধ — {$loan->loan_id}";
            if ($loan->borrower_type === 'external') $note .= " ({$loan->external_name})";
            if ($request->filled('note')) $note .= ' — ' . $request->note;

            return Transaction::create([
                'member_id'        => $loan->borrower_type === 'member' ? $loan->member_id : null,
                'loan_id'          => $loan->id,
                'type'             => $isPenalty ? 'loan_penalty' : 'loan_installment',
                'amount'           => $request->amount,
                'balance_after'    => null,
                'status'           => 'pending',
                'payment_method'   => $request->payment_method,
                'note'             => $note,
                'created_by'       => auth()->id(),
                'transaction_date' => $request->payment_date,
                'receipt_number'   => Loan::generateReceiptNumber(),
            ]);
        });

        return redirect()->route('backend.transactions.receipt', ['receipt_number' => $transaction->receipt_number])
            ->with('success', 'লোন জমার অনুরোধ তৈরি হয়েছে। যাচাই ও অনুমোদনের পর হিসাব আপডেট হবে।');
    }
}
