<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::latest()->paginate(10);
        return view('backend.notifications.index', compact('notifications'));
    }

    public function create()
    {
        return view('backend.notifications.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'message' => 'required|string',
            'type'    => 'required|in:sms,email,both',
        ]);

        Notification::create($request->all());

        return redirect()->route('backend.notifications.index')
            ->with('success', 'নোটিফিকেশন পাঠানো হয়েছে।');
    }

    public function destroy(Notification $notification)
    {
        $notification->delete();
        return redirect()->route('backend.notifications.index')
            ->with('success', 'নোটিফিকেশন মুছে ফেলা হয়েছে।');
    }
}
