<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\ProfitDistribution;
use App\Models\ProfitDistributionItem;
use App\Services\ProfitCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfitDistributionController extends Controller
{
    public function index()
    {
        $distributions = ProfitDistribution::latest('year')->latest('month')->paginate(10);

        $stats = [
            'total_distributed'     => (float) ProfitDistribution::where('status', 'approved')->sum('total_distributed'),
            'this_year_distributed' => (float) ProfitDistribution::where('status', 'approved')->where('year', now()->year)->sum('total_distributed'),
            'total_deposit'         => (float) Member::active()->sum('savings_balance'),
            'total_members_paid'    => ProfitDistributionItem::distinct('member_id')->count('member_id'),
            'total_distributions'   => ProfitDistribution::where('status', 'approved')->count(),
        ];

        return view('backend.profit-distributions.index', compact('distributions', 'stats'));
    }
    public function create()
    {
        $usedPeriods = ProfitDistribution::where('status', 'approved')
            ->get(['year', 'period_type', 'month'])
            ->map(fn ($d) => $d->period_type === 'monthly' ? "{$d->year}-{$d->month} (মাসিক)" : "{$d->year} (বার্ষিক)")
            ->toArray();

        $members = Member::active()->orderBy('name')->get(['id', 'member_id', 'name', 'joining_date']);

        return view('backend.profit-distributions.create', compact('usedPeriods', 'members'));
    }
    public function calculate(Request $request, ProfitCalculationService $service)
    {
        $validated = $this->validateInput($request);

        if ($this->alreadyApproved($validated['year'], $validated['period_type'], $validated['month'])) {
            return back()->with('error', 'এই সময়কালের জন্য ইতিমধ্যে profit distribute করা হয়েছে।')->withInput();
        }

        $preview = $service->preview(
            $validated['year'], $validated['period_type'], $validated['month'],
            $validated['rate_mode'], $validated['profit_rate'], $validated['bonus_rate'], $validated['bonus_min_months'],
            $validated['member_ids'] ?: null,
            $validated['tenure_base_rate'] ?? null,
            $validated['tenure_milestone_months'] ?? null,
            $validated['tenure_milestone_rate'] ?? null,
            $validated['tenure_increment_rate'] ?? null
        );

        return view('backend.profit-distributions.preview', [
            'preview' => $preview,
            'form'    => $validated,
        ]);
    }
    public function approve(Request $request, ProfitCalculationService $service)
    {
        $validated = $this->validateInput($request);

        if ($this->alreadyApproved($validated['year'], $validated['period_type'], $validated['month'])) {
            return back()->with('error', 'এই সময়কালের জন্য ইতিমধ্যে profit distribute করা হয়েছে।');
        }

        // Preview পেজ থেকে আসা per-member রেজাল্ট (admin edit করে থাকলে edited amount/rate সহ)
        $itemsValidated = $request->validate([
            'items'                    => 'required|array|min:1',
            'items.*.member_id'       => 'required|integer|exists:members,id',
            'items.*.profit_rate'     => 'required|numeric|min:0|max:100',
            'items.*.avg_balance'     => 'required|numeric|min:0',
            'items.*.regular_months'  => 'required|integer|min:0|max:12',
            'items.*.base_profit'     => 'required|numeric|min:0',
            'items.*.bonus_amount'    => 'required|numeric|min:0',
            'items.*.total_profit'    => 'required|numeric|min:0',
        ]);

        $distribution = $service->approve(
            $validated['year'], $validated['period_type'], $validated['month'],
            $validated['rate_mode'], $validated['profit_rate'], $validated['bonus_rate'], $validated['bonus_min_months'],
            $itemsValidated['items'],
            $validated['tenure_base_rate'] ?? null,
            $validated['tenure_milestone_months'] ?? null,
            $validated['tenure_milestone_rate'] ?? null,
            $validated['tenure_increment_rate'] ?? null
        );

        return redirect()
            ->route('backend.profit-distributions.show', $distribution)
            ->with('success', "লভ্যাংশ বিতরণ সফলভাবে সম্পন্ন হয়েছে।");
    }
    /**
     * প্রতিটা সদস্যের নাম + মোট জমা + মোট প্রফিট (সব distribution মিলিয়ে, all-time) + সর্বমোট।
     */
    public function memberSummary(Request $request)
    {
        $search = trim((string) $request->get('search', ''));

        $members = Member::active()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('name', 'like', "%{$search}%")
                        ->orWhere('member_id', 'like', "%{$search}%");
                });
            })
            ->selectSub(function ($q) {
                $q->from('transactions')
                    ->selectRaw('COALESCE(SUM(amount), 0)')
                    ->whereColumn('transactions.member_id', 'members.id')
                    ->where('status', 'paid')
                    ->whereIn('type', ['deposit', 'monthly_savings']);
            }, 'total_deposit')
            ->selectSub(function ($q) {
                $q->from('profit_distribution_items')
                    ->selectRaw('COALESCE(SUM(total_profit), 0)')
                    ->whereColumn('profit_distribution_items.member_id', 'members.id');
            }, 'total_profit')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $grandTotals = [
            'deposit' => (float) DB::table('transactions')
                ->where('status', 'paid')
                ->whereIn('type', ['deposit', 'monthly_savings'])
                ->sum('amount'),
            'profit'  => (float) DB::table('profit_distribution_items')->sum('total_profit'),
        ];

        return view('backend.profit-distributions.member-summary', compact('members', 'search', 'grandTotals'));
    }

    public function show(ProfitDistribution $profitDistribution)
    {
        $profitDistribution->load('items.member');
        return view('backend.profit-distributions.show', compact('profitDistribution'));
    }
    private function validateInput(Request $request): array
    {
        $validated = $request->validate([
            'year'                     => 'required|integer|min:2000|max:' . now()->year,
            'period_type'              => 'required|in:yearly,monthly',
            'month'                    => 'required_if:period_type,monthly|nullable|integer|min:1|max:12',
            'rate_mode'                => 'required|in:flat,tenure',
            // flat mode হলে profit_rate লাগবে, tenure mode হলে লাগবে না (frontend disable করে দেবে)
            'profit_rate'              => 'required_if:rate_mode,flat|nullable|numeric|min:0|max:100',
            'bonus_rate'               => 'required|numeric|min:0|max:100',
            'bonus_min_months'         => 'required|integer|min:1|max:12',
            // tenure mode হলে এই ৪টা লাগবে
            'tenure_base_rate'         => 'required_if:rate_mode,tenure|nullable|numeric|min:0|max:100',
            'tenure_milestone_months'  => 'required_if:rate_mode,tenure|nullable|integer|min:1|max:600',
            'tenure_milestone_rate'    => 'required_if:rate_mode,tenure|nullable|numeric|min:0|max:100',
            'tenure_increment_rate'    => 'required_if:rate_mode,tenure|nullable|numeric|min:0|max:100',
            'member_ids'               => 'nullable|array',
            'member_ids.*'             => 'integer|exists:members,id',
        ]);

        $validated['month']       = $validated['period_type'] === 'monthly' ? (int) $validated['month'] : null;
        $validated['member_ids']  = $validated['member_ids'] ?? [];
        // tenure mode-এ profit_rate ইনপুট ব্যবহার হয় না, তাই ০ রাখা হলো (DB-তে audit-এর জন্য tenure_base_rate সেভ হবে)
        $validated['profit_rate'] = $validated['rate_mode'] === 'flat' ? (float) $validated['profit_rate'] : 0.0;

        return $validated;
    }


    private function alreadyApproved(int $year, string $periodType, ?int $month): bool
    {
        $query = ProfitDistribution::where('year', $year)
            ->where('period_type', $periodType)
            ->where('status', 'approved');

        if ($periodType === 'monthly') {
            $query->where('month', $month);
        }

        return $query->exists();
    }
}
