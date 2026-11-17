<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;          // PDF এর জন্য
use Maatwebsite\Excel\Facades\Excel;      // Excel এর জন্য

class ReportController extends Controller
{
    // ── মাসিক রিপোর্ট ──────────────────────────────────────
    public function monthly(Request $request)
    {
        $month = (int) $request->get('month', now()->month);
        $year  = (int) $request->get('year',  now()->year);

        // ── Summary Totals ──
        $deposits = Transaction::deposits()
            ->where('status', 'paid')
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->sum('amount');

        $withdrawals = Transaction::withdrawals()
            ->where('status', 'paid')
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->sum('amount');

        $installments = Transaction::where('type', 'loan_installment')
            ->where('status', 'paid')
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->sum('amount');

        $newLoans = Loan::whereMonth('disburse_date', $month)
            ->whereYear('disburse_date', $year)
            ->where('status', '!=', 'rejected')
            ->sum('principal_amount');

        $newMembers = Member::whereMonth('joining_date', $month)
            ->whereYear('joining_date', $year)
            ->count();

        // ── Counts ──
        $depositCount     = Transaction::deposits()->where('status','paid')->whereMonth('transaction_date',$month)->whereYear('transaction_date',$year)->count();
        $withdrawCount    = Transaction::withdrawals()->where('status','paid')->whereMonth('transaction_date',$month)->whereYear('transaction_date',$year)->count();
        $newLoanCount     = Loan::whereMonth('disburse_date',$month)->whereYear('disburse_date',$year)->where('status','!=','rejected')->count();
        $installmentCount = Transaction::where('type','loan_installment')->where('status','paid')->whereMonth('transaction_date',$month)->whereYear('transaction_date',$year)->count();

        // ── Progress Percentages (relative to deposits) ──
        $maxVal = max($deposits, $withdrawals, $newLoans, $installments, 1);
        $depositPercent     = min(100, round(($deposits     / $maxVal) * 100));
        $withdrawPercent    = min(100, round(($withdrawals  / $maxVal) * 100));
        $loanPercent        = min(100, round(($newLoans     / $maxVal) * 100));
        $installmentPercent = min(100, round(($installments / $maxVal) * 100));

        // ── Detail Lists ──
        $newMembersList = Member::whereMonth('joining_date', $month)
            ->whereYear('joining_date', $year)
            ->orderBy('joining_date')
            ->get(['member_id', 'name', 'joining_date']);

        $newLoansList = Loan::with('member')
            ->whereMonth('disburse_date', $month)
            ->whereYear('disburse_date', $year)
            ->where('status', '!=', 'rejected')
            ->orderBy('disburse_date')
            ->get();

        $transactions = Transaction::with('member')
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->where('status', 'paid')
            ->orderBy('transaction_date')
            ->get();

        $overdueLoans = Loan::with('member')
            ->overdue()
            ->orderBy('due_date')
            ->get();

        return view('backend.reports.monthly', compact(
            'month', 'year',
            'deposits', 'withdrawals', 'installments', 'newLoans', 'newMembers',
            'depositCount', 'withdrawCount', 'newLoanCount', 'installmentCount',
            'depositPercent', 'withdrawPercent', 'loanPercent', 'installmentPercent',
            'newMembersList', 'newLoansList', 'transactions', 'overdueLoans'
        ));
    }

    // ── আয়-ব্যয় চার্ট ─────────────────────────────────────
    public function chart(Request $request)
    {
        $year = (int) $request->get('year', now()->year);

        // ── Yearly totals ──
        $yearlyDeposit      = Transaction::deposits()->where('status','paid')->whereYear('transaction_date',$year)->sum('amount');
        $yearlyWithdraw     = Transaction::withdrawals()->where('status','paid')->whereYear('transaction_date',$year)->sum('amount');
        $yearlyInstallment  = Transaction::where('type','loan_installment')->where('status','paid')->whereYear('transaction_date',$year)->sum('amount');
        $yearlyLoanDisburse = Transaction::where('type','loan_disburse')->where('status','paid')->whereYear('transaction_date',$year)->sum('amount');

        // ── Monthly breakdown (12 months) ──
        $monthlyData = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyData[] = [
                'deposit'     => (float) Transaction::deposits()->where('status','paid')->whereMonth('transaction_date',$m)->whereYear('transaction_date',$year)->sum('amount'),
                'withdraw'    => (float) Transaction::withdrawals()->where('status','paid')->whereMonth('transaction_date',$m)->whereYear('transaction_date',$year)->sum('amount'),
                'installment' => (float) Transaction::where('type','loan_installment')->where('status','paid')->whereMonth('transaction_date',$m)->whereYear('transaction_date',$year)->sum('amount'),
            ];
        }

        return view('backend.reports.chart', compact(
            'year',
            'yearlyDeposit', 'yearlyWithdraw', 'yearlyInstallment', 'yearlyLoanDisburse',
            'monthlyData'
        ));
    }

    // ── PDF Export Page (শুধু form দেখাবে) ──────────────────
    public function exportPdfPage(Request $request)
    {
        return view('backend.reports.export-pdf');
    }

// ── PDF Download ─────────────────────────────────────────
    public function exportPdf(Request $request)
    {
        $month       = (int) $request->get('month', now()->month);
        $year        = (int) $request->get('year',  now()->year);
        $pageSize    = $request->get('page_size', 'A4');
        $orientation = $request->get('orientation', 'portrait');
        $reportType  = $request->get('report_type', 'monthly');

        $deposits     = Transaction::deposits()->where('status','paid')->whereMonth('transaction_date',$month)->whereYear('transaction_date',$year)->sum('amount');
        $withdrawals  = Transaction::withdrawals()->where('status','paid')->whereMonth('transaction_date',$month)->whereYear('transaction_date',$year)->sum('amount');
        $installments = Transaction::where('type','loan_installment')->where('status','paid')->whereMonth('transaction_date',$month)->whereYear('transaction_date',$year)->sum('amount');
        $newLoans     = Loan::whereMonth('disburse_date',$month)->whereYear('disburse_date',$year)->where('status','!=','rejected')->sum('principal_amount');
        $newMembers   = Member::whereMonth('joining_date',$month)->whereYear('joining_date',$year)->count();

        $depositCount     = Transaction::deposits()->where('status','paid')->whereMonth('transaction_date',$month)->whereYear('transaction_date',$year)->count();
        $withdrawCount    = Transaction::withdrawals()->where('status','paid')->whereMonth('transaction_date',$month)->whereYear('transaction_date',$year)->count();
        $newLoanCount     = Loan::whereMonth('disburse_date',$month)->whereYear('disburse_date',$year)->where('status','!=','rejected')->count();
        $installmentCount = Transaction::where('type','loan_installment')->where('status','paid')->whereMonth('transaction_date',$month)->whereYear('transaction_date',$year)->count();

        $newMembersList = Member::whereMonth('joining_date',$month)->whereYear('joining_date',$year)->orderBy('joining_date')->get(['member_id','name','joining_date']);
        $newLoansList   = Loan::with('member')->whereMonth('disburse_date',$month)->whereYear('disburse_date',$year)->where('status','!=','rejected')->orderBy('disburse_date')->get();
        $transactions   = Transaction::with('member')->whereMonth('transaction_date',$month)->whereYear('transaction_date',$year)->where('status','paid')->orderBy('transaction_date')->get();
        $overdueLoans   = Loan::with('member')->overdue()->orderBy('due_date')->get();

        $pdf = Pdf::loadView('backend.reports.pdf', compact(  // ← pdf, export-pdf না
            'month','year','reportType',
            'deposits','withdrawals','installments','newLoans','newMembers',
            'depositCount','withdrawCount','newLoanCount','installmentCount',
            'newMembersList','newLoansList','transactions','overdueLoans'
        ))->setPaper($pageSize, $orientation);

        if ($request->get('preview')) {
            return $pdf->stream("report-{$month}-{$year}.pdf");
        }

        return $pdf->download("report-{$month}-{$year}.pdf");
    }

    // ── Excel Export ────────────────────────────────────────
    public function exportExcel(Request $request)
    {
        $month = $request->month ?? now()->month;
        $year  = $request->year  ?? now()->year;

        return Excel::download(
            new \App\Exports\MonthlyReportExport($month, $year),
            "report-{$month}-{$year}.xlsx"
        );
    }

    // ── অডিট রিপোর্ট ───────────────────────────────────────
    public function audit(Request $request)
    {
        $transactions = Transaction::with(['member', 'creator'])
            ->latest('transaction_date')
            ->paginate(30)
            ->withQueryString();

        return view('backend.reports.audit', compact('transactions'));
    }
}
