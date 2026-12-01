<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Member;
use App\Models\ExternalLoanAccount;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PublicLoanRequestController extends Controller
{
    public function create()
    {
        $portalCustomer = ExternalLoanAccount::find(session('external_loan_account_id'));
        $members = Member::active()
            ->orderBy('name')
            ->get(['id', 'member_id', 'name', 'name_bn', 'phone']);
        $termRates = Setting::loanTermRates('external');
        $memberTermRates = Setting::loanTermRates('member');
        $referralBonusRate = (float) Setting::get('loan_referral_bonus_rate', '2');

        return view('public-loans.create', compact('members', 'termRates', 'memberTermRates', 'referralBonusRate', 'portalCustomer'));
    }

    public function searchMembers(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        if (mb_strlen($term) < 2) {
            return response()->json(['members' => []]);
        }

        $members = Member::active()->where(function ($query) use ($term) {
            $query->where('member_id', 'like', "%{$term}%")
                ->orWhere('name', 'like', "%{$term}%")
                ->orWhere('name_bn', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%");
        })->orderBy('name')->limit(15)->get(['id', 'member_id', 'name', 'name_bn', 'phone']);

        return response()->json(['members' => $members->map(fn (Member $member) => [
            'id' => $member->id,
            'member_id' => $member->member_id,
            'name' => $member->name_bn ?: $member->name,
        ])]);
    }

    public function store(Request $request)
    {
        // Simple honeypot field to discard automated form submissions.
        if ($request->filled('website')) {
            abort(422);
        }

        $type = $request->input('borrower_type', 'external');
        $validated = $request->validate([
            'borrower_type' => 'required|in:member,external',
            'member_id' => [$type === 'member' ? 'required' : 'nullable', 'integer', 'exists:members,id'],
            'external_name' => [$type === 'external' ? 'required' : 'nullable', 'string', 'max:100'],
            'external_phone' => [$type === 'external' ? 'required' : 'nullable', 'string', 'min:10', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'external_nid' => [$type === 'external' ? 'required' : 'nullable', 'string', 'max:30'],
            'external_address' => [$type === 'external' ? 'required' : 'nullable', 'string', 'max:500'],
            'principal_amount' => 'required|numeric|min:100|max:100000000',
            'duration_months' => ['required', 'integer', Rule::in(array_keys(Setting::loanTermRates($type)))],
            'purpose' => 'required|string|max:500',
            'requested_disbursement_method' => 'required|in:bkash,nagad,bank',
            'requested_disbursement_account' => 'required|string|max:80',
            'referrer_member_id' => [$type === 'external' ? 'required' : 'nullable', 'integer', 'exists:members,id'],
            'identity_document_type' => [$type === 'external' ? 'required' : 'nullable', 'in:nid,birth_certificate'],
            'identity_document' => [$type === 'external' ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:1800'],
            'identity_document_back' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:1800'],
            'applicant_photo' => [$type === 'external' ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:1800'],
            'agree' => 'accepted',
        ], [
            'external_name.required' => 'আপনার পূর্ণ নাম লিখুন।',
            'external_phone.required' => 'মোবাইল নম্বর লিখুন।',
            'external_nid.required' => 'NID অথবা জন্ম নিবন্ধন নম্বর লিখুন।',
            'identity_document_type.required' => 'পরিচয়পত্রের ধরন নির্বাচন করুন।',
            'identity_document.required' => 'NID অথবা জন্ম নিবন্ধনের ছবি/PDF আপলোড করুন।',
            'identity_document.max' => 'NID/জন্ম নিবন্ধনের ফাইল সর্বোচ্চ ১.৮ MB হতে পারে। ছোট ছবি বা PDF আপলোড করুন।',
            'identity_document_back.max' => 'NID/জন্ম নিবন্ধনের পেছনের ছবি সর্বোচ্চ ১.৮ MB হতে পারে। ছোট ছবি আপলোড করুন।',
            'applicant_photo.required' => 'আবেদনকারীর নিজের ছবি আপলোড করুন।',
            'applicant_photo.max' => 'আবেদনকারীর ছবি সর্বোচ্চ ১.৮ MB হতে পারে। ছোট ছবি আপলোড করুন।',
            'external_address.required' => 'বর্তমান ঠিকানা লিখুন।',
            'principal_amount.required' => 'কত টাকা লোন চান তা লিখুন।',
            'duration_months.required' => 'লোনের মেয়াদ নির্বাচন করুন।',
            'purpose.required' => 'লোন নেওয়ার কারণ লিখুন।',
            'referrer_member_id.required' => 'সমিতির একজন রেফারেন্স সদস্য নির্বাচন করুন।',
            'agree.accepted' => 'আবেদনের শর্তে সম্মতি দিন।',
        ]);

        $borrower = null;
        if ($type === 'member') {
            $borrower = Member::active()->find($validated['member_id']);
            if (!$borrower) {
                throw ValidationException::withMessages(['member_id' => 'সক্রিয় সমিতি সদস্য নির্বাচন করুন।']);
            }
        } else {
            $validated['external_phone'] = preg_replace('/\D+/', '', $validated['external_phone']);
            if (strlen($validated['external_phone']) < 10) {
                throw ValidationException::withMessages(['external_phone' => 'সঠিক মোবাইল নম্বর লিখুন।']);
            }
        }

        $referenceMember = !empty($validated['referrer_member_id']) ? Member::active()->find($validated['referrer_member_id']) : null;
        if ($type === 'external' && !$referenceMember) {
            return back()->withErrors(['referrer_member_id' => 'সক্রিয় সমিতি সদস্য নির্বাচন করুন।'])->withInput();
        }

        if ($referenceMember && $borrower && $referenceMember->id === $borrower->id) {
            throw ValidationException::withMessages(['referrer_member_id' => 'নিজেকে রেফারেন্স সদস্য হিসেবে নির্বাচন করা যাবে না।']);
        }

        $profitRate = Setting::loanTermRate($type, (int) $validated['duration_months']);
        abort_if($profitRate === null, 422, 'এই মেয়াদের মুনাফার হার নির্ধারিত নেই।');
        $calculation = Loan::calculateInstallmentForTerm(
            (float) $validated['principal_amount'], $profitRate, (int) $validated['duration_months']
        );

        $documentPath = $request->file('identity_document')?->store('loans/identity-documents', 'local');
        $documentBackPath = $request->file('identity_document_back')?->store('loans/identity-documents', 'local');
        $photoPath = $request->file('applicant_photo')?->store('loans/applicant-photos', 'local');
        $loan = Loan::create([
            'borrower_type' => $type,
            'member_id' => $borrower?->id,
            'external_name' => $type === 'external' ? $validated['external_name'] : null,
            'external_phone' => $type === 'external' ? $validated['external_phone'] : null,
            'external_nid' => $type === 'external' ? ($validated['external_nid'] ?? null) : null,
            'external_address' => $type === 'external' ? $validated['external_address'] : null,
            'identity_document_type' => $validated['identity_document_type'] ?? null,
            'identity_document_path' => $documentPath,
            'identity_document_back_path' => $documentBackPath,
            'applicant_photo_path' => $photoPath,
            'public_application_token' => Str::random(64),
            'principal_amount' => $validated['principal_amount'],
            'interest_rate' => $profitRate,
            'profit_rate_basis' => 'term',
            'referrer_member_id' => $referenceMember?->id,
            'referral_bonus_rate' => $referenceMember ? (float) Setting::get('loan_referral_bonus_rate', '2') : 0,
            'requested_disbursement_method' => $validated['requested_disbursement_method'],
            'requested_disbursement_account' => $validated['requested_disbursement_account'],
            'duration_months' => $validated['duration_months'],
            'monthly_installment' => $calculation['monthly_installment'],
            'total_payable' => $calculation['total_payable'],
            'paid_amount' => 0,
            'remaining_amount' => $calculation['total_payable'],
            'status' => 'pending',
            'disburse_date' => now()->toDateString(),
            'due_date' => now()->addMonths((int) $validated['duration_months'])->toDateString(),
            'purpose' => $validated['purpose'],
            'guarantor_member_id' => $referenceMember?->id,
            'guarantor_name' => $referenceMember?->name_bn ?: $referenceMember?->name,
            'guarantor_phone' => $referenceMember?->phone,
        ]);

        if ($type === 'member') {
            return redirect()->route('public-loans.receipt', $loan->public_application_token);
        }

        $phone = trim($validated['external_phone']);
        $digits = preg_replace('/\D+/', '', $phone);
        $initialPassword = substr($digits, -6);
        $account = ExternalLoanAccount::firstOrCreate(
            ['phone' => $phone],
            ['name' => $validated['external_name'], 'password' => Hash::make($initialPassword)]
        );
        $currentAccountId = (int) $request->session()->get('external_loan_account_id', 0);
        if (!$account->wasRecentlyCreated && $currentAccountId !== (int) $account->id) {
            return redirect()->route('public-loans.receipt', $loan->public_application_token)
                ->with('success', 'আপনার আবেদন জমা হয়েছে। ড্যাশবোর্ডে যেতে আগে লগইন করুন।');
        }
        if (!$account->wasRecentlyCreated) {
            $account->update(['name' => $validated['external_name']]);
        }
        $request->session()->regenerate();
        $request->session()->put('external_loan_account_id', $account->id);

        return redirect()->route('public-loans.receipt', $loan->public_application_token)
            ->with('success', 'আপনার আবেদন জমা হয়েছে।')
            ->with($account->wasRecentlyCreated ? 'initial_password' : 'account_exists', $account->wasRecentlyCreated ? $initialPassword : true);
    }

    public function receipt(string $token)
    {
        $loan = Loan::with(['member', 'referrer', 'guarantorMember'])->where('public_application_token', $token)->firstOrFail();
        $portalAccount = ExternalLoanAccount::find(session('external_loan_account_id'));
        $logoPath = Setting::get('logo_main');
        $logo = $logoPath && Storage::disk('public')->exists($logoPath)
            ? Storage::disk('public')->url($logoPath)
            : asset('assets/logo/society-receipt-logo.jpg');

        return view('public-loans.receipt', compact('loan', 'logo', 'portalAccount'));
    }
}
