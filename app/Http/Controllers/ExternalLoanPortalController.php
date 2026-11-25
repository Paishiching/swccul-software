<?php

namespace App\Http\Controllers;

use App\Models\ExternalLoanAccount;
use App\Models\Loan;
use App\Models\Setting;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ExternalLoanPortalController extends Controller
{
    public function loginForm()
    {
        if (session()->has('external_loan_account_id')) {
            return redirect()->route('external-loans.dashboard');
        }
        $logo = $this->logo();
        return view('public-loans.login', compact('logo'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'phone' => 'required|string|max:20',
            'password' => 'required|string|max:100',
        ], ['phone.required' => 'মোবাইল নম্বর লিখুন।', 'password.required' => 'পাসওয়ার্ড লিখুন।']);

        $phone = preg_replace('/\D+/', '', $credentials['phone']);
        $account = ExternalLoanAccount::where('phone', $phone)->first();
        if (!$account || !Hash::check($credentials['password'], $account->password)) {
            throw ValidationException::withMessages(['phone' => 'মোবাইল নম্বর অথবা পাসওয়ার্ড সঠিক নয়।']);
        }

        $request->session()->regenerate();
        $request->session()->put('external_loan_account_id', $account->id);
        return redirect()->intended(route('external-loans.dashboard'));
    }

    public function logout(Request $request)
    {
        $request->session()->forget('external_loan_account_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('external-loans.login')->with('success', 'আপনি নিরাপদে লগআউট করেছেন।');
    }

    private function account(): ExternalLoanAccount
    {
        return ExternalLoanAccount::findOrFail(session('external_loan_account_id'));
    }

    private function logo(): string
    {
        $logoPath = Setting::get('logo_main');
        return $logoPath && Storage::disk('public')->exists($logoPath)
            ? Storage::disk('public')->url($logoPath)
            : asset('assets/logo/society-receipt-logo.jpg');
    }

    private function customerLoans(ExternalLoanAccount $account)
    {
        return Loan::with('referrer')
            ->where('borrower_type', 'external')
            ->where('external_phone', $account->phone)
            ->orderByDesc('created_at');
    }

    public function dashboard()
    {
        $account = $this->account();
        $loans = $this->customerLoans($account)->get();
        $loanIds = $loans->pluck('id');
        $transactions = Transaction::with('loan')->whereIn('loan_id', $loanIds)->latest('transaction_date')->latest()->get();
        $logo = $this->logo();
        return view('public-loans.portal', compact('account', 'loans', 'transactions', 'logo'));
    }

    public function transactions()
    {
        $account = $this->account();
        $loans = $this->customerLoans($account)->get();
        $transactions = Transaction::with('loan')->whereIn('loan_id', $loans->pluck('id'))->latest('transaction_date')->latest()->paginate(25);
        $logo = $this->logo();
        return view('public-loans.transactions', compact('account', 'transactions', 'logo'));
    }

    public function loanReceipt(Loan $loan)
    {
        $account = $this->account();
        abort_unless($loan->borrower_type === 'external' && $loan->external_phone === $account->phone, 404);
        $loan->load('referrer');
        $transactions = Transaction::where('loan_id', $loan->id)->where('type', 'loan_installment')->where('status', 'paid')->orderBy('transaction_date')->get();
        $logo = $this->logo();
        return view('public-loans.loan-receipt', compact('account', 'loan', 'transactions', 'logo'));
    }

    public function profile()
    {
        $account = $this->account();
        $latestLoan = $this->customerLoans($account)->latest('id')->first();
        $latestLoan?->load(['referrer', 'guarantorMember']);
        $logo = $this->logo();
        return view('public-loans.profile', compact('account', 'latestLoan', 'logo'));
    }

    public function profilePhoto()
    {
        $account = $this->account();
        $loan = $this->customerLoans($account)->whereNotNull('applicant_photo_path')->latest('id')->firstOrFail();
        abort_unless(Storage::disk('local')->exists($loan->applicant_photo_path), 404);
        return response()->file(Storage::disk('local')->path($loan->applicant_photo_path), [
            'Cache-Control' => 'private, max-age=300',
        ]);
    }

    public function identityDocument()
    {
        $account = $this->account();
        $loan = $this->customerLoans($account)->whereNotNull('identity_document_path')->latest('id')->firstOrFail();
        abort_unless(Storage::disk('local')->exists($loan->identity_document_path), 404);
        return response()->file(Storage::disk('local')->path($loan->identity_document_path), [
            'Cache-Control' => 'private, max-age=300',
        ]);
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate(['name' => 'required|string|max:100']);
        $account = $this->account();
        $account->update(['name' => $validated['name']]);
        return back()->with('success', 'প্রোফাইলের তথ্য হালনাগাদ হয়েছে।');
    }

    public function passwordForm()
    {
        $account = $this->account();
        $logo = $this->logo();
        return view('public-loans.password', compact('account', 'logo'));
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.min' => 'নতুন পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের হতে হবে।',
            'password.confirmed' => 'নতুন পাসওয়ার্ড দুবার একইভাবে লিখুন।',
        ]);
        $account = $this->account();
        if (!Hash::check($validated['current_password'], $account->password)) {
            throw ValidationException::withMessages(['current_password' => 'বর্তমান পাসওয়ার্ড সঠিক নয়।']);
        }
        $account->update(['password' => Hash::make($validated['password'])]);
        return back()->with('success', 'পাসওয়ার্ড পরিবর্তন হয়েছে।');
    }

    public function requestPayment(Request $request)
    {
        $account = $this->account();
        $validated = $request->validate([
            'loan_id' => ['required', 'integer', Rule::exists('loans', 'id')->where(fn ($q) => $q->where('borrower_type', 'external')->where('external_phone', $account->phone))],
            'installment_months' => 'required|integer|in:1,2',
            'payment_method' => 'required|in:bkash,nagad,bank,cash',
            'reference' => 'nullable|string|max:100',
        ], ['loan_id.required' => 'যে লোনে টাকা জমা দেবেন সেটি নির্বাচন করুন।']);

        $transaction = DB::transaction(function () use ($validated, $account) {
            $loan = $this->customerLoans($account)->whereKey($validated['loan_id'])->lockForUpdate()->firstOrFail();
            if (!in_array($loan->status, ['active', 'overdue'], true)) {
                throw ValidationException::withMessages(['loan_id' => 'অনুমোদিত ও চালু লোনে কিস্তি জমার অনুরোধ করা যাবে।']);
            }
            $pendingTotal = Transaction::where('loan_id', $loan->id)->where('type', 'loan_installment')->where('status', 'pending')->sum('amount');
            $available = max(0, (float) $loan->remaining_amount - (float) $pendingTotal);
            if ($available <= 0) {
                throw ValidationException::withMessages(['loan_id' => 'এই লোনের বাকি টাকা ইতিমধ্যে জমা বা অনুমোদনের অপেক্ষায় আছে।']);
            }
            $installmentMonths = (int) $validated['installment_months'];
            $amount = min((float) $loan->monthly_installment * $installmentMonths, $available);
            $coveredMonths = (float) $loan->monthly_installment > 0
                ? min($installmentMonths, max(1, (int) ceil($amount / (float) $loan->monthly_installment)))
                : $installmentMonths;

            return Transaction::create([
                'receipt_number' => Transaction::generateReceiptNumber(),
                'member_id' => null,
                'loan_id' => $loan->id,
                'type' => 'loan_installment',
                'amount' => $amount,
                'balance_after' => null,
                'status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'reference' => $validated['reference'] ?? null,
                'note' => 'বহিরাগত আবেদনকারীর ' . $coveredMonths . ' মাসের কিস্তি জমার অনুরোধ — ' . $loan->loan_id . ' (' . $loan->external_name . ')',
                'transaction_date' => now()->toDateString(),
            ]);
        });

        return redirect()->route('external-loans.dashboard')
            ->with('success', 'জমার অনুরোধ জমা হয়েছে। যাচাই ও অনুমোদনের পর বকেয়া হালনাগাদ হবে।')
            ->with('payment_transaction_id', $transaction->id);
    }

    public function receipt(Transaction $transaction)
    {
        $account = $this->account();
        abort_unless($transaction->loan_id && $this->customerLoans($account)->whereKey($transaction->loan_id)->exists(), 404);
        $transaction->load('loan');
        $logo = $this->logo();
        return view('public-loans.payment-receipt', compact('account', 'transaction', 'logo'));
    }
}
