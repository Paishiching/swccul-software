<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Setting;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PublicMemberDepositController extends Controller
{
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
        $logoPath = Setting::get('logo_main');
        $logo = $logoPath && Storage::disk('public')->exists($logoPath)
            ? Storage::disk('public')->url($logoPath)
            : asset('assets/logo/society-receipt-logo.jpg');
        $payment = $this->paymentChannels();

        return view('public-deposits.create', compact('logo', 'payment'));
    }

    public function searchMembers(Request $request)
    {
        $query = trim((string) $request->query('q', ''));
        $membersQuery = Member::active();

        if (mb_strlen($query) >= 2) {
            $membersQuery->where(function ($builder) use ($query) {
                $builder->where('member_id', 'like', "%{$query}%")
                    ->orWhere('name', 'like', "%{$query}%")
                    ->orWhere('name_bn', 'like', "%{$query}%");
            });
        }

        $members = $membersQuery
            ->orderBy('name')
            ->limit($query === '' ? 100 : 15)
            ->get(['id', 'member_id', 'name', 'name_bn', 'phone'])
            ->map(fn (Member $member) => [
                'id' => $member->id,
                'member_id' => $member->member_id,
                'name' => $member->name_bn ?: $member->name,
                'phone' => $member->phone,
            ]);

        return response()->json(['members' => $members]);
    }

    public function store(Request $request)
    {
        if ($request->filled('website')) abort(422);

        $validated = $request->validate([
            'member_id' => 'required|string|max:40',
            'phone' => 'required|string|min:10|max:20|regex:/^[0-9+\-\s]+$/',
            'amount' => 'required|numeric|min:100|max:100000000',
            'deposit_type' => 'required|in:share,savings',
            'payment_method' => 'required|in:cash,bkash,nagad,bank',
            'sender_number' => 'nullable|string|max:30',
            'reference' => 'nullable|string|max:100',
            'transaction_date' => 'required|date|before_or_equal:today',
            'payment_proof' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'note' => 'nullable|string|max:255',
        ], [
            'member_id.required' => 'সদস্য আইডি লিখুন।',
            'phone.required' => 'সদস্যের রেজিস্টার্ড মোবাইল নম্বর লিখুন।',
            'amount.min' => 'সর্বনিম্ন ১০০ টাকা জমা দেওয়া যাবে।',
            'deposit_type.required' => 'জমার খাত নির্বাচন করুন।',
            'transaction_date.before_or_equal' => 'ভবিষ্যতের তারিখ দেওয়া যাবে না।',
            'payment_proof.image' => 'পেমেন্টের প্রমাণ হিসেবে ছবি আপলোড করুন।',
            'payment_proof.max' => 'ছবির আকার সর্বোচ্চ ৫ MB হতে পারবে।',
        ]);

        $phone = preg_replace('/\D+/', '', $validated['phone']);
        $member = Member::active()->where('member_id', trim($validated['member_id']))
            ->whereRaw("REPLACE(REPLACE(REPLACE(phone, '+', ''), '-', ''), ' ', '') = ?", [$phone])
            ->first();

        if (!$member) {
            throw ValidationException::withMessages([
                'member_id' => 'সদস্য আইডি ও রেজিস্টার্ড মোবাইল নম্বর মিলছে না, অথবা সদস্য সক্রিয় নন।',
            ]);
        }

        if (!empty($validated['reference']) && Transaction::where('member_id', $member->id)->where('reference', $validated['reference'])->exists()) {
            throw ValidationException::withMessages(['reference' => 'এই ট্রানজেকশন নম্বর আগেই জমা হয়েছে।']);
        }

        $proofPath = $request->hasFile('payment_proof')
            ? $request->file('payment_proof')->store('payment_proofs', 'public')
            : null;
        $receiptToken = Str::random(64);
        $transaction = DB::transaction(fn () => Transaction::create([
                'public_receipt_token' => $receiptToken,
                'member_id' => $member->id,
                'type' => $validated['deposit_type'] === 'share' ? 'deposit' : 'monthly_savings',
                'amount' => $validated['amount'],
                'balance_after' => null,
                'status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'reference' => $validated['reference'] ?: null,
                'payment_proof' => $proofPath,
                'note' => trim(implode(' | ', array_filter([
                    $validated['deposit_type'] === 'share' ? 'শেয়ার জমা' : 'সঞ্চয় জমা',
                    !empty($validated['sender_number']) ? 'প্রেরকের নম্বর: ' . $validated['sender_number'] : null,
                    $validated['note'] ?? null,
                    'পাবলিক ফর্মের অনুরোধ',
                ]))),
                'transaction_date' => $validated['transaction_date'],
                'receipt_number' => Transaction::generateReceiptNumber(),
            ]));

        return redirect()->route('public-deposits.receipt', $transaction->public_receipt_token)
            ->with('success', 'আপনার জমা সফলভাবে পাঠানো হয়েছে। কমিটি অনুমোদন করলে সদস্যের হিসাবে যোগ হবে।');
    }

    public function receipt(string $token)
    {
        $transaction = Transaction::with('member')
            ->where('public_receipt_token', $token)
            ->whereIn('type', ['deposit', 'monthly_savings'])
            ->firstOrFail();

        $logoPath = Setting::get('logo_main');
        $logo = $logoPath && Storage::disk('public')->exists($logoPath)
            ? Storage::disk('public')->url($logoPath)
            : asset('assets/logo/society-receipt-logo.jpg');

        return view('public-deposits.receipt', compact('transaction', 'logo', 'token'));
    }
}
