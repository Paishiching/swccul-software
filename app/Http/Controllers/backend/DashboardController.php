<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Transaction;
use App\Models\Loan;
use App\Models\LoanInstallment;

use App\Models\Notice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


class DashboardController extends Controller
{
    public function index()
    {
        $now   = Carbon::now();
        $year  = $now->year;
        $month = $now->month;

        $loansTableOk = Schema::hasTable('loans')
            && Schema::hasColumn('loans', 'status')
            && Schema::hasColumn('loans', 'remaining_amount');

        // ── STAT CARDS ─────────────────────────────────────────
        $totalMembers     = Member::count();
        $membersThisMonth = Member::whereYear('joining_date', $year)
            ->whereMonth('joining_date', $month)->count();

        $totalSavings = Member::sum('savings_balance');

        $lastMonthSavings = Transaction::where('type', 'deposit')
            ->where('status', 'paid')
            ->whereYear('transaction_date', $month === 1 ? $year - 1 : $year)
            ->whereMonth('transaction_date', $month === 1 ? 12 : $month - 1)
            ->sum('amount');

        $thisMonthDeposit = Transaction::where('type', 'deposit')
            ->where('status', 'paid')
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $month)
            ->sum('amount');

        $savingsGrowth = $lastMonthSavings > 0
            ? round((($thisMonthDeposit - $lastMonthSavings) / $lastMonthSavings) * 100, 1)
            : 0;

        $activeLoansSum   = 0;
        $activeLoansCount = 0;
        $overdueNotices   = 0;
        $activeLoans      = collect();
        $overdueList      = collect();

        // ── PROFIT BREAKDOWN (Principal vs Interest) ───────────
        $totalDisbursed          = 0;
        $totalInterestEarned     = 0;
        $totalPrincipalRecovered = 0;

        if ($loansTableOk) {
            $activeLoansSum   = Loan::whereIn('status', ['active', 'overdue'])->sum('remaining_amount');
            $activeLoansCount = Loan::whereIn('status', ['active', 'overdue'])->count();
            $overdueNotices   = Loan::where('status', 'overdue')->count();

            $activeLoans = Loan::with('member')
                ->whereIn('status', ['active', 'overdue'])
                ->orderByDesc('remaining_amount')
                ->take(4)
                ->get();

            $overdueList = Loan::with('member')
                ->where('status', 'overdue')
                ->orderByDesc('due_date')
                ->take(4)
                ->get()
                ->map(function ($loan) {
                    $loan->overdue_days = $loan->due_date
                        ? (int) $loan->due_date->diffInDays(now())
                        : 0;
                    return $loan;
                });

            $totalDisbursed = Loan::whereIn('status', ['active', 'overdue', 'completed'])->sum('principal_amount');

            if (Schema::hasTable('loan_installments') && Schema::hasColumn('loan_installments', 'interest_part')) {
                $totalInterestEarned     = LoanInstallment::where('status', 'paid')->sum('interest_part');
                $totalPrincipalRecovered = LoanInstallment::where('status', 'paid')->sum('principal_part');
            }
        }

        // ── MONTHLY CHART (12 months) ───────────────────────────
        $chartData = [];
        for ($m = 1; $m <= 12; $m++) {
            $chartData['deposits'][$m] = Transaction::where('type', 'deposit')
                ->where('status', 'paid')
                ->whereYear('transaction_date', $year)
                ->whereMonth('transaction_date', $m)
                ->sum('amount');

            $chartData['withdrawals'][$m] = Transaction::where('type', 'withdraw')
                ->where('status', 'paid')
                ->whereYear('transaction_date', $year)
                ->whereMonth('transaction_date', $m)
                ->sum('amount');

            $chartData['loan_disburse'][$m] = Transaction::where('type', 'loan_disburse')
                ->whereYear('transaction_date', $year)
                ->whereMonth('transaction_date', $m)
                ->sum('amount');
        }

        // ── MEMBER PIE ─────────────────────────────────────────
        $memberStats = [
            'active'   => Member::where('status', 'active')->count(),
            'inactive' => Member::where('status', 'inactive')->count(),
            'pending'  => Member::where('status', 'pending')->count(),
        ];

        // ── RECENT TRANSACTIONS ────────────────────────────────
        $recentTransactions = Transaction::with('member')
            ->latest('transaction_date')
            ->take(6)
            ->get();

        // ── NOTICES ────────────────────────────────────────────
        $notices = Notice::active()->orderByDesc('notice_date')->take(4)->get();

        // ── TODAY SUMMARY ──────────────────────────────────────
        $todayDeposit = Transaction::where('type', 'deposit')
            ->where('status', 'paid')
            ->whereDate('transaction_date', $now->toDateString())
            ->sum('amount');

        $todayWithdraw = Transaction::where('type', 'withdraw')
            ->where('status', 'paid')
            ->whereDate('transaction_date', $now->toDateString())
            ->sum('amount');

        $newApplications = Member::where('status', 'pending')
            ->whereDate('created_at', $now->toDateString())
            ->count();

        // ── RECENT JOINERS ─────────────────────────────────────
        $recentMembers = Member::latest('joining_date')->take(4)->get();

        return view('backend.dashboard.index', compact(
            'totalMembers', 'membersThisMonth',
            'totalSavings', 'savingsGrowth', 'thisMonthDeposit',
            'activeLoansSum', 'activeLoansCount',
            'totalDisbursed', 'totalInterestEarned', 'totalPrincipalRecovered',
            'chartData', 'year',
            'memberStats',
            'recentTransactions',
            'notices',
            'todayDeposit', 'todayWithdraw', 'newApplications', 'overdueNotices',
            'activeLoans',
            'recentMembers',
            'overdueList'
        ));
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('member.login')->with('success', 'সফলভাবে লগআউট হয়েছে।');
    }
}
