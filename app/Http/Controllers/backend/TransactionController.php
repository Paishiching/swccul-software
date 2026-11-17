<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('member');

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
            'type'             => 'required|in:deposit,withdraw,loan_installment,monthly_savings,loan_disburse',
            'amount'           => 'required|numeric|min:1',
            'payment_method'   => 'required|in:cash,bkash,nagad,bank',
            'reference'        => 'nullable|string|max:100',
            'note'             => 'nullable|string|max:500',
            'transaction_date' => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {
            $member = Member::where('id', $validated['member_id'])->lockForUpdate()->firstOrFail();

            if ($validated['type'] === 'withdraw' && $member->savings_balance < $validated['amount']) {
                throw new \Exception('অপর্যাপ্ত ব্যালেন্স। উত্তোলন সম্ভব নয়।');
            }

            if (in_array($validated['type'], ['deposit', 'monthly_savings'])) {
                $isFirst = Transaction::where('member_id', $member->id)
                    ->where('type', 'admission_fee')
                    ->doesntExist();

                if ($isFirst) {
                    Transaction::create([
                        'receipt_number'   => Transaction::generateReceiptNumber(),
                        'member_id'        => $member->id,
                        'type'             => 'admission_fee',
                        'amount'           => 100,
                        'payment_method'   => $validated['payment_method'],
                        'balance_after'    => $member->savings_balance,
                        'status'           => 'paid',
                        'note'             => 'ভর্তি ফি — ' . $member->member_id,
                        'transaction_date' => $validated['transaction_date'],
                        'created_by'       => auth()->id(),
                    ]);
                }
            }

            if (in_array($validated['type'], ['deposit', 'monthly_savings'])) {
                $member->increment('savings_balance', $validated['amount']);
            } elseif ($validated['type'] === 'withdraw') {
                $member->decrement('savings_balance', $validated['amount']);
            }

            $member->refresh();

            Transaction::create(array_merge($validated, [
                'receipt_number' => Transaction::generateReceiptNumber(),
                'balance_after'  => $member->savings_balance,
                'status'         => 'paid',
                'created_by'     => auth()->id(),
            ]));
        });

        return redirect()
            ->route('backend.transactions.index')
            ->with('success', 'লেনদেন সফলভাবে সম্পন্ন হয়েছে।');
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
        $transaction->load('member', 'creator');
        return view('backend.transactions.show', compact('transaction'));
    }

    public function destroy(Transaction $transaction)
    {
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
            $transaction = Transaction::where('receipt_number', $request->receipt_number)->first();
        }
        return view('backend.transactions.receipt', compact('transaction'));
    }

    public function memberRequests()
    {
        $requests = Transaction::with('member')
            ->whereNotNull('requested_by')
            ->latest()
            ->paginate(20);

        return view('backend.transactions.member-requests', compact('requests'));
    }

    // Approve deposit/withdraw request
    public function approveRequest(Transaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return back()->with('error', 'এই অনুরোধ ইতিমধ্যে প্রক্রিয়া করা হয়েছে।');
        }

        try {
            DB::transaction(function () use ($transaction) {
                $txn = Transaction::where('id', $transaction->id)->lockForUpdate()->firstOrFail();

                if ($txn->status !== 'pending') {
                    throw new \Exception('এই অনুরোধ ইতিমধ্যে প্রক্রিয়া করা হয়েছে।');
                }

                $member = Member::where('id', $txn->member_id)->lockForUpdate()->firstOrFail();

                if ($txn->type === 'deposit') {
                    $member->increment('savings_balance', $txn->amount);
                } elseif ($txn->type === 'withdraw') {
                    if ($member->savings_balance < $txn->amount) {
                        throw new \Exception('সদস্যের ব্যালেন্স পর্যাপ্ত নেই।');
                    }
                    $member->decrement('savings_balance', $txn->amount);
                }

                $member->refresh();

                $txn->update([
                    'status'         => 'paid',
                    'balance_after'  => $member->savings_balance,
                    'created_by'     => auth()->id(),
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
                $transaction->member->notify(new \App\Notifications\TransactionApprovedNotification($transaction));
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

    // Reject request
    public function rejectRequest(Request $request, Transaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return back()->with('error', 'এই অনুরোধ ইতিমধ্যে প্রক্রিয়া করা হয়েছে।');
        }

        $transaction->update([
            'status'        => 'rejected',
            'reject_reason' => $request->reason ?? 'অনুমোদন হয়নি।',
        ]);

        if ($transaction->member) {
            try {        $transactions = $query->latest('transaction_date')->paginate(20)->withQueryString();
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
