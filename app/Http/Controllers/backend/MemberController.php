<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    // ── Index ──────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Member::withCount(['loans', 'transactions']);

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $members = $query->latest()->paginate(15)->withQueryString();

        $counts = [
            'all'      => Member::count(),
            'active'   => Member::where('status', 'active')->count(),
            'inactive' => Member::where('status', 'inactive')->count(),
            'pending'  => Member::where('status', 'pending')->count(),
        ];

        return view('backend.members.index', compact('members', 'counts'));
    }

    // ── Create ─────────────────────────────────────────────
    public function create()
    {
        // এটা শুধু preview — actual member_id store() এ server-side regenerate হবে
        $nextMemberId = Member::generateNextMemberId();
        return view('backend.members.create', compact('nextMemberId'));
    }

    // ── Store ──────────────────────────────────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:100',
            'name_bn'           => 'nullable|string|max:100',
            'phone'             => 'required|string|unique:members,phone',
            'email'             => 'nullable|email|unique:members,email',
            'nid'               => 'nullable|string|unique:members,nid',
            'date_of_birth'     => 'nullable|date|before:today',
            'address'           => 'nullable|string|max:500',
            'photo'             => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nominee_name'      => 'nullable|string|max:100',
            'nominee_phone'     => 'nullable|string|max:15',
            'nominee_relation'  => 'nullable|string|max:50',
            'joining_date'      => 'required|date',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('members/photos', 'public');
        }

        $validated['status'] = 'pending';

        $member = DB::transaction(function () use ($validated) {
            $validated['member_id'] = Member::generateNextMemberId();
            return Member::create($validated);
        });
        $member->notify(new \App\Notifications\MemberRegisteredNotification());

        return redirect()
            ->route('backend.members.show', $member)
            ->with('success', "সদস্য {$member->member_id} সফলভাবে নিবন্ধিত হয়েছে।");
    }

    // ── Show ───────────────────────────────────────────────
    public function show(Member $member)
    {
        $member->load([
            'transactions' => fn($q) => $q->latest()->take(10),
            'loans',
        ]);

        // Share deposits and monthly savings both count as member deposits.
        $recentDeposits = $member->transactions()
            ->whereIn('type', ['deposit', 'monthly_savings'])
            ->where('status', 'paid')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->take(2)
            ->get();
        $lastShareDeposit = $recentDeposits->get(0);
        $previousShareDeposit = $recentDeposits->get(1);
        $depositTransactions = $member->transactions()
            ->whereIn('type', ['deposit', 'monthly_savings'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->take(50)
            ->get();

        return view('backend.members.show', compact('member', 'lastShareDeposit', 'previousShareDeposit', 'depositTransactions'));
    }

    // ── Edit ───────────────────────────────────────────────
    public function edit(Member $member)
    {
        return view('backend.members.edit', compact('member'));
    }

    // ── Update ─────────────────────────────────────────────
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'member_id'        => 'required|string|max:20|unique:members,member_id,' . $member->id,
            'name'             => 'required|string|max:100',
            'name_bn'          => 'nullable|string|max:100',
            'phone'            => ['required', Rule::unique('members', 'phone')->ignore($member->id)],
            'email'            => ['nullable', 'email', Rule::unique('members', 'email')->ignore($member->id)],
            'nid'              => ['nullable', Rule::unique('members', 'nid')->ignore($member->id)],
            'date_of_birth'    => 'nullable|date|before:today',
            'address'          => 'nullable|string|max:500',
            'photo'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status'           => 'required|in:active,inactive,pending',
            'nominee_name'     => 'nullable|string|max:100',
            'nominee_phone'    => 'nullable|string|max:15',
            'nominee_relation' => 'nullable|string|max:50',
            'joining_date'     => 'required|date',
        ]);

        if ($request->hasFile('photo')) {
            if ($member->photo) Storage::disk('public')->delete($member->photo);
            $validated['photo'] = $request->file('photo')->store('members/photos', 'public');
        }

        $member->update($validated);

        return redirect()
            ->route('backend.members.show', $member)
            ->with('success', 'সদস্যের তথ্য সফলভাবে আপডেট হয়েছে।');
    }

    // ── Destroy ────────────────────────────────────────────
    public function destroy(Member $member)
    {
        if ($member->activeLoans()->exists()) {
            return back()->with('error', 'সক্রিয় ঋণ থাকায় সদস্য মুছে ফেলা যাবে না।');
        }

        if ($member->photo) {
            Storage::disk('public')->delete($member->photo);
        }

        $member->delete();

        return redirect()
            ->route('backend.members.index')
            ->with('success', 'সদস্য সফলভাবে মুছে ফেলা হয়েছে।');
    }

    public function updatePassword(Request $request, Member $member)
    {
        $request->validate([
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        $member->update([
            'password' => bcrypt($request->new_password),
        ]);

        return back()->with('success', 'পাসওয়ার্ড সফলভাবে পরিবর্তন হয়েছে।');
    }

    // ── Activate / Deactivate ──────────────────────────────
    public function toggleStatus(Member $member)
    {
        $wasPending = $member->status === 'pending';   // ← notun line: toggle er age status dhore rakha

        $member->update([
            'status' => $member->status === 'active' ? 'inactive' : 'active',
        ]);

        // ── Notification: শুধু pending → active হলেই "approved" notify যাবে,
        // পরে active ↔ inactive টগল করলে বারবার notification যাবে না ──
        if ($wasPending && $member->status === 'active') {                      // ← notun block
            $member->notify(new \App\Notifications\MemberApprovedNotification());
        }

        return back()->with('success', 'সদস্যের অবস্থা পরিবর্তন হয়েছে।');
    }

    public function nextId()
    {
        return response()->json([
            'member_id' => Member::generateNextMemberId()
        ]);
    }

    public function admissionFeeStatus(Member $member)
    {
        $hasPaid = Transaction::where('member_id', $member->id)
            ->where('type', 'admission_fee')
            ->exists();
        return response()->json(['has_paid' => $hasPaid]);
    }

    public function verify()
    {
        $pendingMembers = Member::where('status', 'pending')
            ->latest()
            ->get();

        $pendingCount = Member::where('status', 'pending')->count();
        $activeCount  = Member::where('status', 'active')->count();

        return view('backend.members.verify', compact('pendingMembers', 'pendingCount', 'activeCount'));
    }

    // ── AJAX Search (NID / Phone) ────────────────────────────
    public function search(Request $request)
    {
        $query = $request->get('query', '');

        $members = Member::where('nid', $query)
            ->orWhere('phone', $query)
            ->orWhere('phone', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        return response()->json(['members' => $members]);
    }
}
