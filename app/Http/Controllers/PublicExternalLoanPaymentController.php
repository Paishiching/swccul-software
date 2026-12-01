<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Setting;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PublicExternalLoanPaymentController extends Controller
{
    private function logo(): string
    {
        $logoPath = Setting::get('logo_main');
        return $logoPath && Storage::disk('public')->exists($logoPath)
            ? Storage::disk('public')->url($logoPath)
            : asset('assets/logo/society-receipt-logo.jpg');
    }

    private function normalizedPhone(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone);
    }

    private function paymentChannels(): array
    {
        return [
            'bkash' => Setting::get('payment_bkash_number', '01617763027'),
            'nagad' => Setting::get('payment_nagad_number', '01690068136'),
            'bank_enabled' => Setting::get('payment_bank_enabled', '0') === '1',
            'bank_account_name' => Setting::get('payment_bank_account_name', 'Pashiching Marma'),
            'bank_name' => Setting::get('payment_bank_name', 'IFIC BANK'),
            'bank_branch' => Setting::get('payment_bank_branch', 'Motijheel'),
            'bank_division' => Setting::get('payment_bank_division', 'Dhaka'),
            'bank_account_number' => Setting::get('payment_bank_account_number', '0124323242'),
        ];
    }

    public function create()
    {
        $logo = $this->logo();
        $payment = $this->paymentChannels();
        return view('public-loans.public-payment', compact('logo', 'payment'));
    }

    public function search(Request $request)
    {
        $validated = $request->validate(['q' => 'required|string|min:2|max:100']);
        $query = trim($validated['q']);
        $nameQuery = mb_strtolower($query);
        $digits = $this->normalizedPhone($query);

        $loans = Loan::with('member:id,name,name_bn,phone')
            ->whereIn('borrower_type', ['external', 'member'])
            ->whereIn('status', ['active', 'overdue'])
            ->where(function ($builder) use ($query, $nameQuery, $digits) {
                $builder->where('loan_id', 'like', "%{$query}%")
                    ->orWhere(function ($external) use ($nameQuery, $digits) {
                        $external->where('borrower_type', 'external')
                            ->where(function ($match) use ($nameQuery, $digits) {
                                $match->whereRaw('LOWER(external_name) LIKE ?', ['%' . $nameQuery . '%']);
                                if (strlen($digits) >= 4) $match->orWhere('external_phone', 'like', '%' . $digits . '%');
                            });
                    })
                    ->orWhereHas('member', function ($member) use ($nameQuery, $digits) {
                        $member->where(function ($match) use ($nameQuery, $digits) {
                            $match->whereRaw('LOWER(name) LIKE ?', ['%' . $nameQuery . '%'])
                                ->orWhereRaw('LOWER(COALESCE(name_bn, \'\')) LIKE ?', ['%' . $nameQuery . '%']);
                            if (strlen($digits) >= 4) {
                                $match->orWhereRaw("REPLACE(REPLACE(REPLACE(phone, '+', ''), '-', ''), ' ', '') LIKE ?", ['%' . $digits . '%']);
                            }
                        });
                    });
            })
            ->orderByDesc('id')
            ->limit(100)
            ->get(['id', 'loan_id', 'borrower_type', 'member_id', 'external_name', 'external_phone', 'principal_amount', 'total_payable', 'paid_amount', 'remaining_amount', 'monthly_installment', 'duration_months', 'status']);

        $options = $loans->map(function (Loan $loan) {
            $pending = (float) Transaction::where('loan_id', $loan->id)
                ->where('type', 'loan_installment')->where('status', 'pending')->sum('amount');
            $available = max(0, (float) $loan->remaining_amount - $pending);
            return [
                'id' => $loan->id,
                'loan_id' => $loan->loan_id,
                'name' => $loan->borrower_name,
                'phone' => $loan->borrower_phone,
                'borrower_type' => $loan->borrower_type,
                'principal' => (float) $loan->principal_amount,
                'total_payable' => (float) $loan->total_payable,
                'paid' => (float) $loan->paid_amount,
                'remaining' => $available,
                'monthly_installment' => (float) $loan->monthly_installment,
                'duration_months' => (int) $loan->duration_months,
                'status' => $loan->status,
            ];
        })->filter(fn ($loan) => $loan['remaining'] > 0 && $loan['monthly_installment'] > 0)->values();

        return response()->json(['loans' => $options]);
    }

    public function store(Request $request)
    {
        if ($request->filled('website')) abort(422);

        $validated = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'phone' => 'required|string|min:10|max:20|regex:/^[0-9+\-\s()]+$/',
            'loan_id' => 'required|integer',
            'payment_plan' => 'required|in:one_month,two_months,partial',
            'partial_amount' => 'nullable|numeric|min:1',
            'payment_method' => 'required|in:bkash,nagad,bank,cash',
            'transaction_date' => 'required|date|before_or_equal:today',
            'sender_number' => 'nullable|string|max:30',
            'reference' => 'nullable|string|max:100',
            'payment_proof' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'loan_id.required' => 'আপনার লোনটি খুঁজে নির্বাচন করুন।',
            'payment_plan.required' => 'কিস্তি দেওয়ার ধরন নির্বাচন করুন।',
            'partial_amount.min' => 'আংশিক জমার পরিমাণ কমপক্ষে ১ টাকা হতে হবে।',
            'payment_proof.max' => 'পেমেন্টের ছবির আকার সর্বোচ্চ ৫ MB হতে পারবে।',
        ]);

        if ($validated['payment_plan'] === 'partial' && empty($validated['partial_amount'])) {
            throw ValidationException::withMessages(['partial_amount' => 'আংশিক জমার পরিমাণ লিখুন।']);
        }

        $phone = $this->normalizedPhone($validated['phone']);
        $name = mb_strtolower(trim($validated['name']));
        $loan = Loan::with('member')
            ->whereKey($validated['loan_id'])
            ->whereIn('borrower_type', ['external', 'member'])
            ->whereIn('status', ['active', 'overdue'])
            ->first();

        if (!$loan || mb_strtolower(trim((string) $loan->borrower_name)) !== $name || $this->normalizedPhone((string) $loan->borrower_phone) !== $phone) {
            throw ValidationException::withMessages(['loan_id' => 'নাম, ফোন ও লোনের তথ্য মেলেনি। আবার খুঁজে লোন নির্বাচন করুন।']);
        }

        if (!empty($validated['reference']) && Transaction::where('reference', $validated['reference'])->exists()) {
            throw ValidationException::withMessages(['reference' => 'এই ট্রানজেকশন নম্বর আগে জমা হয়েছে।']);
        }

        $proofPath = $request->hasFile('payment_proof')
            ? $request->file('payment_proof')->store('payment_proofs', 'public')
            : null;
        $token = Str::random(64);

        try {
            $transaction = DB::transaction(function () use ($loan, $validated, $phone, $proofPath, $token) {
                $loan = Loan::whereKey($loan->id)->lockForUpdate()->firstOrFail();
                $pending = (float) Transaction::where('loan_id', $loan->id)
                    ->where('type', 'loan_installment')->where('status', 'pending')->sum('amount');
                $available = max(0, (float) $loan->remaining_amount - $pending);
                if ($available <= 0) {
                    throw ValidationException::withMessages(['loan_id' => 'এই লোনের বাকি টাকা ইতিমধ্যে জমা বা অনুমোদনের অপেক্ষায় আছে।']);
                }

                $isPartial = $validated['payment_plan'] === 'partial';
                $months = $validated['payment_plan'] === 'two_months' ? 2 : 1;
                $amount = $isPartial
                    ? (float) $validated['partial_amount']
                    : min((float) $loan->monthly_installment * $months, $available);
                if ($amount > $available) {
                    throw ValidationException::withMessages(['partial_amount' => 'জমার পরিমাণ বর্তমান বকেয়ার চেয়ে বেশি হতে পারবে না।']);
                }
                $coveredMonths = min($months, max(1, (int) ceil($amount / (float) $loan->monthly_installment)));
                $noteParts = [
                    ($isPartial ? 'ঋণগ্রহীতার আংশিক কিস্তি জমার অনুরোধ' : 'ঋণগ্রহীতার ' . $coveredMonths . ' মাসের কিস্তি জমার অনুরোধ') . ' — ' . $loan->loan_id . ' (' . $loan->borrower_name . ')',
                    !empty($validated['sender_number']) ? 'প্রেরকের নম্বর: ' . $validated['sender_number'] : null,
                    'পাবলিক লিংকের অনুরোধ',
                ];

                return Transaction::create([
                    'public_receipt_token' => $token,
                    'receipt_number' => Transaction::generateReceiptNumber(),
                    'member_id' => null,
                    'loan_id' => $loan->id,
                    'type' => 'loan_installment',
                    'amount' => $amount,
                    'balance_after' => null,
                    'status' => 'pending',
                    'payment_method' => $validated['payment_method'],
                    'reference' => $validated['reference'] ?? null,
                    'payment_proof' => $proofPath,
                    'note' => implode(' | ', array_filter($noteParts)),
                    'transaction_date' => $validated['transaction_date'],
                ]);
            });
        } catch (\Throwable $exception) {
            if ($proofPath) Storage::disk('public')->delete($proofPath);
            throw $exception;
        }

        return redirect()->route('public-loan-payments.receipt', $transaction->public_receipt_token)
            ->with('success', 'আপনার পেমেন্ট সফলভাবে জমা হয়েছে। অনুমোদনের পর লোনের বকেয়া হালনাগাদ হবে।');
    }

    public function receipt(string $token)
    {
        $transaction = Transaction::with('loan.member')
            ->where('public_receipt_token', $token)
            ->where('type', 'loan_installment')
            ->firstOrFail();
        $loanRemaining = (float) ($transaction->loan?->remaining_amount ?? 0);
        $pendingAmount = $transaction->status === 'pending'
            ? (float) Transaction::where('loan_id', $transaction->loan_id)
                ->where('type', 'loan_installment')->where('status', 'pending')->sum('amount')
            : 0;
        $projectedRemaining = max(0, $loanRemaining - $pendingAmount);
        $logo = $this->logo();
        return view('public-loans.public-payment-receipt', compact('transaction', 'logo', 'projectedRemaining'));
    }
}
