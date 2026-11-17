<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with('member');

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
            'total_disbursed'      => Loan::sum('principal_amount'),
            'total_profit'         => Loan::where('status', 'completed')
                ->get()
                ->sum(fn($loan) => $loan->total_payable - $loan->principal_amount),
            'total_due_profit'     => $totalDueProfit,
            'total_due_principal'  => $totalActiveDue - $totalDueProfit,
            'total_pending_count'  => Loan::where('status', 'pending')->count(),
            'total_pending_amount' => Loan::where('status', 'pending')->sum('principal_amount'),
            'total_collected'      => Loan::sum('paid_amount'),
        ];

        return view('backend.loans.index', compact('loans', 'summary'));
    }
    public function create()
    {
        $members = Member::active()->orderBy('name')->get(['id', 'member_id', 'name', 'name_bn']);
        return view('backend.loans.create', compact('members'));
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
            'duration_months'  => 'required|integer|min:1|max:120',
            'disburse_date'    => 'required|date',
            'purpose'          => 'nullable|string|max:200',
            'guarantor_name'   => 'nullable|string|max:100',
            'guarantor_phone'  => 'nullable|string|max:15',
            'remarks'          => 'nullable|string|max:500',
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
        $transactions = Transaction::where('member_id', $loan->member_id)
            ->where('type', 'loan_installment')
            ->latest('transaction_date')
            ->take(12)
            ->get();

        return view('backend.loans.show', compact('loan', 'transactions'));
    }

    public function edit(Loan $loan)
    {
        $members = Member::active()->orderBy('name')->get(['id', 'member_id', 'name', 'name_bn']);
        return view('backend.loans.edit', compact('loan', 'members'));
    }

    public function update(Request $request, Loan $loan)
    {
        $borrowerType = $request->input('borrower_type', $loan->borrower_type);

        $rules = [
            'borrower_type'    => 'required|in:member,external',
            'principal_amount' => 'required|numeric|min:100',
            'interest_rate'    => 'required|numeric|min:0|max:50',
            'duration_months'  => 'required|integer|min:1|max:120',
            'disburse_date'    => 'required|date',
            'purpose'          => 'nullable|string|max:200',
            'guarantor_name'   => 'nullable|string|max:100',
            'guarantor_phone'  => 'nullable|string|max:15',
            'remarks'          => 'nullable|string|max:500',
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

        // মূল ঋণের পরিমাণ/মেয়াদ/হার পরিবর্তন হলে কিস্তি পুনরায় হিসাব করুন
        $calc = Loan::calculateInstallment(
            (float) $validated['principal_amount'],
            (float) $validated['interest_rate'],
            (int) $validated['duration_months']
        );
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
        if ($loan->status !== 'pending') {
            return back()->with('error', 'এই ঋণ অনুমোদনযোগ্য নয়।');
        }

        DB::transaction(function () use ($loan) {
            $loan->update([
                'status'        => 'active',
                'approved_date' => now()->toDateString(),
                'approved_by'   => auth()->id(),
                'receipt_number' => Loan::generateReceiptNumber(),
            ]);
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

            if ($loan->borrower_type === 'member' && $loan->member_id) {
                Transaction::create([
                    'member_id'        => $loan->member_id,
                    'type'             => 'loan_disburse',
                    'amount'           => $loan->principal_amount,
                    'balance_after'    => optional($loan->member)->savings_balance,
                    'status'           => 'paid',
                    'payment_method'   => 'cash',
                    'note'             => "ঋণ বিতরণ — {$loan->loan_id}",
                    'created_by'       => auth()->id(),
                    'transaction_date' => $loan->disburse_date,
                ]);
            }
        });

        return back()->with('success', "ঋণ {$loan->loan_id} অনুমোদিত ও বিতরণ হয়েছে।");
    }

    // ── Reject ─────────────────────────────────────────────
    public function reject(Request $request, Loan $loan)
    {
        $request->validate(['remarks' => 'required|string|max:500']);

        $loan->update([
            'status'  => 'rejected',
            'remarks' => $request->remarks,
        ]);

        return back()->with('success', 'ঋণ আবেদন প্রত্যাখ্যান করা হয়েছে।');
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
        $request->validate([
            'loan_id'        => 'required|exists:loans,id',
            'amount'         => 'required|numeric|min:1',
            'payment_date'   => 'required|date',
            'payment_method' => 'required|in:cash,bkash,bank,other',
        ]);

        $loan = Loan::findOrFail($request->loan_id);

        if (!in_array($loan->status, ['active', 'overdue'])) {
            return back()->with('error', 'এই ঋণে কিস্তি নেওয়া সম্ভব নয়।');
        }

        DB::transaction(function () use ($loan, $request) {

            $note = $loan->borrower_type === 'member'
                ? "কিস্তি পরিশোধ — {$loan->loan_id}"
                : "কিস্তি পরিশোধ — {$loan->loan_id} ({$loan->external_name})";

            $transaction = Transaction::create([
                'member_id'        => $loan->borrower_type === 'member' ? $loan->member_id : null,
                'type'             => 'loan_installment',
                'amount'           => $request->amount,
                'balance_after'    => $loan->borrower_type === 'member' ? optional($loan->member)->savings_balance : null,
                'status'           => 'paid',
                'payment_method'   => $request->payment_method,
                'note'             => $note,
                'created_by'       => auth()->id(),
                'transaction_date' => $request->payment_date,
                'receipt_number'   => Loan::generateReceiptNumber(),
            ]);

            if ($loan->borrower_type === 'member' && $loan->member) {
                try {
                    $loan->member->notify(new \App\Notifications\LoanInstallmentPaidNotification($transaction));
                } catch (\Throwable $e) {
                    \Log::error('Loan installment notification failed', [
                        'loan_id' => $loan->id,
                        'error'   => $e->getMessage(),
                    ]);
                }
            }

            // ── কিস্তি allocation: পুরনো unpaid installment আগে পরিশোধ হবে ──
            $remaining = (float) $request->amount;

            $installments = $loan->installments()
                ->whereIn('status', ['pending', 'partial', 'overdue'])
                ->orderBy('installment_no')
                ->get();

            foreach ($installments as $installment) {
                if ($remaining <= 0) break;

                $due   = $installment->amount - $installment->paid_amount;
                $apply = min($remaining, $due);

                $installment->paid_amount    += $apply;
                $installment->transaction_id = $transaction->id;

                if ($installment->paid_amount >= $installment->amount) {
                    $installment->status    = 'paid';
                    $installment->paid_date = $request->payment_date;
                } else {
                    $installment->status = 'partial';
                }

                $installment->save();
                $remaining -= $apply;
            }

            $loan->increment('paid_amount', $request->amount);
            $loan->save(); // boot() এ remaining_amount ও status auto-update হবে
        });

        return back()->with('success', "৳" . number_format($request->amount) . " কিস্তি সফলভাবে পরিশোধ হয়েছে।");
    }
}
