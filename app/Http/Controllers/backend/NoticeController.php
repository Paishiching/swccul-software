<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function index(Request $request)
    {
        $query = Notice::with('creator')->latest();

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($q2) use ($q) {
                $q2->where('title', 'like', "%{$q}%")
                    ->orWhere('title_bn', 'like', "%{$q}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('status')) {
            $query->where('is_active', (bool) $request->status);
        }

        $notices = $query->paginate(15)->withQueryString();

        return view('backend.notices.index', compact('notices'));
    }

    public function create()
    {
        return view('backend.notices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:200',
            'title_bn'    => 'nullable|string|max:200',
            'body'        => 'required|string',
            'body_bn'     => 'nullable|string',
            'type'        => 'required|in:general,meeting,payment,urgent',
            'priority'    => 'required|in:low,medium,high',
            'notice_date' => 'required|date',
            'expiry_date' => 'nullable|date|after:notice_date',
            'is_active'   => 'nullable',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['is_active']  = $request->input('is_active', '0') === '1';

        $notice = Notice::create($validated);

        if ($validated['is_active']) {
            dispatch(new \App\Jobs\SendNoticeNotifications($notice));
        }

        return redirect()
            ->route('backend.notices.index')
            ->with('success', 'নোটিশ সফলভাবে প্রকাশিত হয়েছে।');
    }

    public function show(Notice $notice)
    {
        return view('backend.notices.show', compact('notice'));
    }

    public function edit(Notice $notice)
    {
        return view('backend.notices.edit', compact('notice'));
    }

    public function update(Request $request, Notice $notice)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:200',
            'title_bn'    => 'nullable|string|max:200',
            'body'        => 'required|string',
            'body_bn'     => 'nullable|string',
            'type'        => 'required|in:general,meeting,payment,urgent',
            'priority'    => 'required|in:low,medium,high',
            'notice_date' => 'required|date',
            'expiry_date' => 'nullable|date|after:notice_date',
            'is_active'   => 'nullable',
        ]);

        $validated['is_active'] = $request->input('is_active', '0') === '1';
        $notice->update($validated);

        return redirect()
            ->route('backend.notices.show', $notice)
            ->with('success', 'নোটিশ আপডেট হয়েছে।');
    }

    public function destroy(Notice $notice)
    {
        $notice->delete();

        return redirect()
            ->route('backend.notices.index')
            ->with('success', 'নোটিশ মুছে ফেলা হয়েছে।');
    }

    public function toggleActive(Notice $notice)
    {
        $notice->update(['is_active' => !$notice->is_active]);
        return back()->with('success', 'নোটিশের অবস্থা পরিবর্তন হয়েছে।');
    }
}
