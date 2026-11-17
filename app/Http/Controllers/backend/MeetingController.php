<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    public function index()
    {
        $meetings = Meeting::latest()->paginate(10);
        return view('backend.meetings.index', compact('meetings'));
    }

    public function create()
    {
        return view('backend.meetings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'meeting_date' => 'required|date',
            'meeting_time' => 'required',
            'location'     => 'nullable|string|max:255',
            'description'  => 'nullable|string',
        ]);

        Meeting::create($request->all());

        return redirect()->route('backend.meetings.index')
            ->with('success', 'সভা তফসিল সফলভাবে যোগ করা হয়েছে।');
    }

    public function show(Meeting $meeting)
    {
        return view('backend.meetings.show', compact('meeting'));
    }

    public function edit(Meeting $meeting)
    {
        return view('backend.meetings.edit', compact('meeting'));
    }

    public function update(Request $request, Meeting $meeting)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'meeting_date' => 'required|date',
            'meeting_time' => 'required',
            'location'     => 'nullable|string|max:255',
            'description'  => 'nullable|string',
            'status'       => 'required|in:scheduled,completed,cancelled',
        ]);

        $meeting->update($request->all());

        return redirect()->route('backend.meetings.index')
            ->with('success', 'সভা তফসিল আপডেট হয়েছে।');
    }

    public function destroy(Meeting $meeting)
    {
        $meeting->delete();
        return redirect()->route('backend.meetings.index')
            ->with('success', 'সভা তফসিল মুছে ফেলা হয়েছে।');
    }
}
