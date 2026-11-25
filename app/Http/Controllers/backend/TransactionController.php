<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['member', 'loan']);

        if ($request->filled('search')) {
            $query->whereHas('member', fn($q) => $q->search($request->search))
                ->orWhere('txn_id', 'like', "%{$request->search}%")
                ->orWhere('receipt_number', 'like', "%{$request->search}%");
        }

        if ($request->filled('type'))   $query->where('type', $request->type);
        if ($request->filled('status')) $query->where('status', $request->status);

        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        $transactions = $query
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        $summary = [
            'total_deposit'  => Transaction::deposits()->where('status', 'paid')->sum('amount'),
            'total_withdraw' => Transaction::withdrawals()->where('status', 'paid')->sum('amount'),
            'total_overdue'  => Transaction::overdue()->count(),
        ];

        return view('backend.transactions.index', compact('transactions', 'summary'));
    }

    public function create()
    {
        $members = Member::active()->orderBy('name')->get(['id', 'member_id', 'name', 'savings_balance']);
        return view('backend.transactions.create', compact('members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id'        => 'required|exists:members,id',
            'collection_type'  => 'required|in:share_deposit,savings_deposit,share_penalty,withdraw',
            'amount'           => 'required|numeric|min:1',
            'payment_method'   => 'required|in:cash,bkash,nagad,bank',
            'reference'        => 'nullable|string|max:100',
            'note'             => 'nullable|string|max:500',
            'transaction_date' => 'required|date',
        ]);

        $createdTransaction = DB::transaction(function () use ($validated) {
            $member = Member::where('id', $validated['member_id'])->lockForUpdate()->firstOrFail();
            if ($validated['collection_type'] === 'withdraw' && (float) $validated['amount'] > (float) $member->savings_balance) {
                throw \Illuminate\Validation\ValidationException::withMessages(['amount' => 'সদস্যের সঞ্চয় ব্যালেন্সের চেয়ে বেশি উত্তোলন করা যাবে না।']);
            }

            $transactionType = match ($validated['collection_type']) {
                'share_deposit' => 'deposit',
                'savings_deposit' => 'monthly_savings',
                'share_penalty' => 'share_penalty',
                'withdraw' => 'withdraw',
            };

            $requiresApproval = in_array($transactionType, ['deposit', 'monthly_savings', 'share_penalty'], true);

            if (!$requiresApproval && $transactionType === 'withdraw') {
                $member->decrement('savings_balance', $validated['amount']);
            }

            $member->refresh();
            $description = match ($validated['collection_type']) {
                'share_deposit' => 'শেয়ার জমা',
                'savings_deposit' => 'সঞ্চয় জমা',
                'share_penalty' => 'শেয়ারের জরিমানা জমা',
                'withdraw' => 'সঞ্চয় উত্তোলন',
            };
            $note = trim($description . (!empty($validated['note']) ? ' — ' . $validated['note'] : ''));

            $transaction = Transaction::create([
                'member_id' => $member->id,
                'type' => $transactionType,
                'amount' => $validated['amount'],
                'transaction_date' => $validated['transaction_date'],
                'payment_method' => $validated['payment_method'],
                'reference' => $validated['reference'] ?? null,
                'note' => $note,
                'receipt_number' => Transaction::generateReceiptNumber(),
                'balance_after'  => $requiresApproval ? null : $member->savings_balance,
                'status'         => $requiresApproval ? 'pending' : 'paid',
                'created_by'     => auth()->id(),
            ]);

            return $transaction;
        });

        return redirect()
            ->route('backend.transactions.receipt', ['receipt_number' => $createdTransaction->receipt_number])
            ->with('success', $createdTransaction->status === 'pending'
                ? 'জমার অনুরোধ পাঠানো হয়েছে। অনুমোদনের পর ব্যালেন্সে যোগ হবে।'
                : 'লেনদেন সফলভাবে সম্পন্ন হয়েছে। রসিদ প্রিন্ট বা সংরক্ষণ করুন।');
    }

    public function edit(Transaction $transaction)
    {
        $transaction->load('member');
        return view('backend.transactions.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:cash,bkash,nagad,bank',
            'reference'      => 'nullable|string|max:100',
            'note'           => 'nullable|string|max:500',
        ]);

        $transaction->update($validated);

        return redirect()
            ->route('backend.transactions.show', $transaction)
            ->with('success', 'লেনদেন সফলভাবে আপডেট হয়েছে।');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('member', 'creator', 'approver', 'loan');
        return view('backend.transactions.show', compact('transaction'));
    }

    public function destroy(Transaction $transaction)
    {
        if ($transaction->loan_id || in_array($transaction->type, ['loan_disburse', 'referral_bonus'], true)) {
            return back()->with('error', 'অনুমোদিত লোন লেনদেন সরাসরি মুছে ফেলা যাবে না, এতে কিস্তি ও বকেয়ার হিসাব ভুল হতে পারে।');
        }

        if ($transaction->transaction_date->isToday() && $transaction->status === 'paid') {
            DB::transaction(function () use ($transaction) {
                $member = Member::where('id', $transaction->member_id)->lockForUpdate()->first();

                if ($member) {
                    if (in_array($transaction->type, ['deposit', 'monthly_savings'])) {
                        $member->decrement('savings_balance', $transaction->amount);
                    } elseif ($transaction->type === 'withdraw') {
                        $member->increment('savings_balance', $transaction->amount);
                    }
                }

                $transaction->update(['status' => 'cancelled']);
                $transaction->delete();
            });

            return back()->with('success', 'লেনদেন বাতিল করা হয়েছে।');
        }

        return back()->with('error', 'শুধুমাত্র আজকের লেনদেন বাতিল করা যাবে।');
    }

    public function bkash()
    {
        $members = Member::active()->orderBy('name')->get(['id', 'member_id', 'name', 'savings_balance']);
        $recentTransactions = Transaction::with('member')
            ->where('payment_method', 'bkash')
            ->latest('transaction_date')
            ->limit(30)
            ->get();

        return view('backend.transactions.bkash', compact('members', 'recentTransactions'));
    }

    public function nagad()
    {
        $members = Member::active()->orderBy('name')->get(['id', 'member_id', 'name', 'savings_balance']);
        $recentTransactions = Transaction::with('member')
            ->where('payment_method', 'nagad')
            ->latest('transaction_date')
            ->limit(30)
            ->get();

        return view('backend.transactions.nagad', compact('members', 'recentTransactions'));
    }

    public function qr()
    {
        $members = Member::active()->orderBy('name')->get(['id', 'member_id', 'name', 'savings_balance']);
        $recentTransactions = Transaction::with('member')
            ->whereIn('payment_method', ['bkash', 'nagad', 'bank'])
            ->latest('transaction_date')
            ->limit(30)
            ->get();

        return view('backend.transactions.qr', compact('members', 'recentTransactions'));
    }

    public function receipt(Request $request)
    {
        $transaction = null;
        if ($request->filled('receipt_number')) {
            $transaction = Transaction::with(['member', 'creator', 'approver', 'loan.referrer'])
                ->where('receipt_number', $request->receipt_number)
                ->first();
            if (!$transaction) {
                $loan = Loan::with(['member', 'approvedBy'])
                    ->where('receipt_number', $request->receipt_number)
                    ->first();

                if ($loan) {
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
                        'created_at' => $loan->created_at,
                        'updated_at' => $loan->updated_at,
                        'approved_by' => $loan->approved_by,
                        'approved_at' => $loan->approved_date,
                    ]);
                    $transaction->setRelation('loan', $loan);
                    $transaction->setRelation('member', $loan->member);
                    $transaction->setRelation('approver', $loan->approvedBy);
                }
            }
        } elseif ($request->filled('transaction_id')) {
            $transaction = Transaction::with(['member', 'creator', 'approver', 'loan.referrer'])
                ->find($request->integer('transaction_id'));
        }

        // Older transactions may predate receipt numbering. Assign a stable
        // receipt number when their receipt is first opened.
        if ($transaction && !$transaction->receipt_number) {
            $transaction->receipt_number = Transaction::generateReceiptNumber();
            $transaction->save();
        }
        return view('backend.transactions.receipt', compact('transaction'));
    }

    public function memberRequests()
    {
        $requests = Transaction::with(['member', 'loan'])
            ->where(function ($query) {
                $query->whereNotNull('requested_by')
                    ->orWhere(function ($pending) {
                        $pending->where('status', 'pending')
                            ->whereIn('type', ['deposit', 'monthly_savings', 'withdraw', 'loan_installment', 'loan_penalty', 'share_penalty']);
                    });
            })
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(20);

        return view('backend.transactions.member-requests', compact('requests'));
    }

    // Approve deposit/withdraw request
    public function approveRequest(Transaction $transaction)
    {
        $this->ensureApprovalAuthority('backend.transactions.approve');

        if ($transaction->status !== 'pending') {
            return back()->with('error', 'এই অনুরোধ ইতিমধ্যে প্রক্রিয়া করা হয়েছে।');
        }

        try {
            DB::transaction(function () use ($transaction) {
                $txn = Transaction::where('id', $transaction->id)->lockForUpdate()->firstOrFail();

                if ($txn->status !== 'pending') {
                    throw new \Exception('এই অনুরোধ ইতিমধ্যে প্রক্রিয়া করা হয়েছে।');
                }

                $member = $txn->member_id
                    ? Member::whereKey($txn->member_id)->lockForUpdate()->firstOrFail()
                    : null;
                $loan = $txn->loan_id
                    ? \App\Models\Loan::whereKey($txn->loan_id)->lockForUpdate()->firstOrFail()
                    : null;

                if (in_array($txn->type, ['deposit', 'monthly_savings'], true)) {
                    if (!$member) throw new \Exception('এই জমার সঙ্গে সদস্যের হিসাব যুক্ত নেই।');
                    $member->increment('savings_balance', $txn->amount);
                    $member->refresh();

                    $hasAdmissionFee = Transaction::where('member_id', $member->id)
                        ->where('type', 'admission_fee')
                        ->where('status', 'paid')
                        ->exists();
                    if (!$hasAdmissionFee) {
                        Transaction::create([
                            'receipt_number'   => Transaction::generateReceiptNumber(),
                            'member_id'        => $member->id,
                            'type'             => 'admission_fee',
                            'amount'           => 100,
                            'payment_method'   => $txn->payment_method,
                            'balance_after'    => $member->savings_balance,
                            'status'           => 'paid',
                            'note'             => 'ভর্তি ফি — ' . $member->member_id,
                            'transaction_date' => $txn->transaction_date,
                            'created_by'       => auth()->id(),
                            'approved_by'      => auth()->id(),
                            'approved_at'      => now(),
                        ]);
                    }
                } elseif ($txn->type === 'withdraw') {
                    if (!$member || $member->savings_balance < $txn->amount) {
                        throw new \Exception('সদস্যের ব্যালেন্স পর্যাপ্ত নেই।');
                    }
                    $member->decrement('savings_balance', $txn->amount);
                    $member->refresh();
                } elseif ($txn->type === 'loan_installment') {
                    if (!$loan || !in_array($loan->status, ['active', 'overdue'], true)) {
                        throw new \Exception('এই লোনে কিস্তি অনুমোদন করা যাবে না।');
                    }
                    if ((float) $txn->amount > (float) $loan->remaining_amount) {
                        throw new \Exception('জমার অঙ্ক লোনের বর্তমান বকেয়ার চেয়ে বেশি।');
                    }
                    $this->applyLoanRepayment($loan, $txn);
                } elseif ($txn->type === 'loan_penalty' && !$loan) {
                    throw new \Exception('এই জরিমানার সঙ্গে লোনের হিসাব যুক্ত নেই।');
                } elseif (!in_array($txn->type, ['share_penalty', 'loan_penalty'], true)) {
                    throw new \Exception('এই লেনদেনের ধরন অনুমোদন করা যাবে না।');
                }

                $txn->update([
                    'status'         => 'paid',
                    'balance_after'  => $member?->savings_balance,
                    'approved_by'    => auth()->id(),
                    'approved_at'    => now(),
                    'receipt_number' => $txn->receipt_number ?: Transaction::generateReceiptNumber(),
                ]);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        // ── Notification: transaction commit hoye jawar por pathano হচ্ছে,
        // যাতে DB::transaction() rollback হলে ভুল notification না যায়। ──
        $transaction->refresh()->load('member');
        if ($transaction->member) {
            try {
                if ($transaction->type === 'loan_installment') {
                    $transaction->member->notify(new \App\Notifications\LoanInstallmentPaidNotification($transaction));
                } else {
                    $transaction->member->notify(new \App\Notifications\TransactionApprovedNotification($transaction));
                }
                Log::info('Notification sent successfully', ['member_id' => $transaction->member->id]);
            } catch (\Throwable $e) {
                Log::error('Notification FAILED', [
                    'member_id' => $transaction->member->id,
                    'error'     => $e->getMessage(),
                    'trace'     => $e->getTraceAsString(),
                ]);
            }
        }

        return back()->with('success', 'অনুরোধ অনুমোদন করা হয়েছে।');
    }

    private function ensureApprovalAuthority(string $permission): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->hasRole('super-admin') || $user->can($permission)), 403,
            'শুধুমাত্র সুপারঅ্যাডমিন বা অনুমোদিত কমিটি সদস্য এই অনুরোধ অনুমোদন করতে পারবেন।');
    }

    private function applyLoanRepayment(\App\Models\Loan $loan, Transaction $transaction): void
    {
        $amountLeft = (float) $transaction->amount;
        $installments = $loan->installments()
            ->whereIn('status', ['pending', 'partial', 'overdue'])
            ->orderBy('installment_no')
            ->lockForUpdate()
            ->get();

        foreach ($installments as $installment) {
            if ($amountLeft <= 0) break;
            $due = (float) $installment->amount - (float) $installment->paid_amount;
            $apply = min($amountLeft, $due);
            $installment->paid_amount += $apply;
            $installment->transaction_id = $transaction->id;
            if ($installment->paid_amount >= $installment->amount) {
                $installment->status = 'paid';
                $installment->paid_date = $transaction->transaction_date;
            } else {
                $installment->status = 'partial';
            }
            $installment->save();
            $amountLeft -= $apply;
        }

        $loan->paid_amount = min((float) $loan->total_payable, (float) $loan->paid_amount + (float) $transaction->amount);
        $loan->remaining_amount = max(0, (float) $loan->total_payable - (float) $loan->paid_amount);
        if ((float) $loan->remaining_amount <= 0) {
            $loan->status = 'completed';
        }
        $loan->save();
    }

    // Reject request
    public function rejectRequest(Request $request, Transaction $transaction)
    {
        $this->ensureApprovalAuthority('backend.transactions.reject');

        if ($transaction->status !== 'pending') {
            return back()->with('error', 'এই অনুরোধ ইতিমধ্যে প্রক্রিয়া করা হয়েছে।');
        }

        try {
            DB::transaction(function () use ($request, $transaction) {
                $txn = Transaction::whereKey($transaction->id)->lockForUpdate()->firstOrFail();
                if ($txn->status !== 'pending') {
                    throw new \Exception('এই অনুরোধ ইতিমধ্যে প্রক্রিয়া করা হয়েছে।');
                }
                $txn->update([
                    'status'        => 'rejected',
                    'reject_reason' => $request->reason ?? 'অনুমোদন হয়নি।',
                ]);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        $transaction->refresh()->load('member');
        if ($transaction->member) {
            try {
                $transaction->member->notify(new \App\Notifications\TransactionRejectedNotification($transaction));
                Log::info('Reject notification sent successfully', ['member_id' => $transaction->member->id]);
            } catch (\Throwable $e) {
                Log::error('Reject notification FAILED', [
                    'member_id' => $transaction->member->id,
                    'error'     => $e->getMessage(),
                ]);
            }
        }

        return back()->with('success', 'অনুরোধ বাতিল করা হয়েছে।');
    }
}
