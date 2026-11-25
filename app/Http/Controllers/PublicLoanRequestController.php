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
        $referralBonusRate = (float) Setting::get('loan_referral_bonus_rate', '2');

        return view('public-loans.create', compact('members', 'termRates', 'referralBonusRate', 'portalCustomer'));
    }

    public function store(Request $request)
    {
        // Simple honeypot field to discard automated form submissions.
        if ($request->filled('website')) {
            abort(422);
        }

        $validated = $request->validate([
            'external_name' => 'required|string|max:100',
            'external_phone' => ['required', 'string', 'min:10', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'external_nid' => 'required|string|max:30',
            'external_address' => 'required|string|max:500',
            'principal_amount' => 'required|numeric|min:100|max:100000000',
            'duration_months' => ['required', 'integer', Rule::in(array_keys(Setting::loanTermRates('external')))],
            'purpose' => 'required|string|max:500',
            'requested_disbursement_method' => 'required|in:bkash,nagad,bank',
            'requested_disbursement_account' => 'required|string|max:80',
            'referrer_member_id' => 'required|integer|exists:members,id',
            'identity_document_type' => 'required|in:nid,birth_certificate',
            'identity_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'applicant_photo' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'agree' => 'accepted',
        ], [
            'external_name.required' => 'আপনার পূর্ণ নাম লিখুন।',
            'external_phone.required' => 'মোবাইল নম্বর লিখুন।',
            'external_nid.required' => 'NID অথবা জন্ম নিবন্ধন নম্বর লিখুন।',
            'identity_document_type.required' => 'পরিচয়পত্রের ধরন নির্বাচন করুন।',
            'identity_document.required' => 'NID অথবা জন্ম নিবন্ধনের ছবি/PDF আপলোড করুন।',
            'applicant_photo.required' => 'আবেদনকারীর নিজের ছবি আপলোড করুন।',
            'external_address.required' => 'বর্তমান ঠিকানা লিখুন।',
            'principal_amount.required' => 'কত টাকা লোন চান তা লিখুন।',
            'duration_months.required' => 'লোনের মেয়াদ নির্বাচন করুন।',
            'purpose.required' => 'লোন নেওয়ার কারণ লিখুন।',
            'referrer_member_id.required' => 'সমিতির একজন রেফারেন্স সদস্য নির্বাচন করুন।',
            'agree.accepted' => 'আবেদনের শর্তে সম্মতি দিন।',
        ]);

        $validated['external_phone'] = preg_replace('/\D+/', '', $validated['external_phone']);
        if (strlen($validated['external_phone']) < 10) {
            throw ValidationException::withMessages(['external_phone' => 'সঠিক মোবাইল নম্বর লিখুন।']);
        }

        $referenceMember = Member::active()->find($validated['referrer_member_id']);
        if (!$referenceMember) {
            return back()->withErrors(['referrer_member_id' => 'সক্রিয় সমিতি সদস্য নির্বাচন করুন।'])->withInput();
        }

        $profitRate = Setting::loanTermRate('external', (int) $validated['duration_months']);
        abort_if($profitRate === null, 422, 'এই মেয়াদের মুনাফার হার নির্ধারিত নেই।');
        $calculation = Loan::calculateInstallmentForTerm(
            (float) $validated['principal_amount'], $profitRate, (int) $validated['duration_months']
        );

        $documentPath = null;
        $documentPath = $request->file('identity_document')->store('loans/identity-documents', 'local');
        $photoPath = $request->file('applicant_photo')->store('loans/applicant-photos', 'local');
        $loan = Loan::create([
            'borrower_type' => 'external',
            'external_name' => $validated['external_name'],
            'external_phone' => $validated['external_phone'],
            'external_nid' => $validated['external_nid'] ?? null,
            'external_address' => $validated['external_address'],
            'identity_document_type' => $validated['identity_document_type'],
            'identity_document_path' => $documentPath,
            'applicant_photo_path' => $photoPath,
            'public_application_token' => Str::random(64),
            'principal_amount' => $validated['principal_amount'],
            'interest_rate' => $profitRate,
            'profit_rate_basis' => 'term',
            'referrer_member_id' => $validated['referrer_member_id'] ?? null,
            'referral_bonus_rate' => !empty($validated['referrer_member_id']) ? (float) Setting::get('loan_referral_bonus_rate', '2') : 0,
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
            'guarantor_member_id' => $referenceMember->id,
            'guarantor_name' => $referenceMember->name_bn ?: $referenceMember->name,
            'guarantor_phone' => $referenceMember->phone,
        ]);

        $phone = trim($validated['external_phone']);
        $digits = preg_replace('/\D+/', '', $phone);
        $initialPassword = substr($digits, -6);
        $account = ExternalLoanAccount::firstOrCreate(
            ['phone' => $phone],
            ['name' => $validated['external_name'], 'password' => Hash::make($initialPassword)]
        );
        $currentAccountId = (int) $request->session()->get('external_loan_account_id', 0);
        if (!$account->wasRecentlyCreated && $currentAccountId !== (int) $account->id) {
            return redirect()->route('external-loans.login')->with('success', 'আবেদন জমা হয়েছে। এই ফোন নম্বরে আগে থেকেই অ্যাকাউন্ট আছে; ড্যাশবোর্ডে ঢুকতে লগইন করুন।');
        }
        if (!$account->wasRecentlyCreated) {
            $account->update(['name' => $validated['external_name']]);
        }
        $request->session()->regenerate();
        $request->session()->put('external_loan_account_id', $account->id);

        return redirect()->route('external-loans.dashboard')
            ->with('success', 'আপনার আবেদন জমা হয়েছে।')
            ->with($account->wasRecentlyCreated ? 'initial_password' : 'account_exists', $account->wasRecentlyCreated ? $initialPassword : true);
    }

    public function receipt(string $token)
    {
        $loan = Loan::with(['referrer', 'guarantorMember'])->where('public_application_token', $token)->firstOrFail();
        $portalAccount = ExternalLoanAccount::find(session('external_loan_account_id'));
        $logoPath = Setting::get('logo_main');
        $logo = $logoPath && Storage::disk('public')->exists($logoPath)
            ? Storage::disk('public')->url($logoPath)
            : asset('assets/logo/society-receipt-logo.jpg');

        return view('public-loans.receipt', compact('loan', 'logo', 'portalAccount'));
    }
}
