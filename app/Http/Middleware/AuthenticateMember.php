<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticateMember
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('member')->check()) {
            return redirect()->route('member.login');
        }

        // শুধু active member login করতে পারবে
        if (Auth::guard('member')->user()->status !== 'active') {
            Auth::guard('member')->logout();
            return redirect()->route('member.login')
                ->withErrors(['phone' => 'আপনার অ্যাকাউন্ট সক্রিয় নয়। Admin-এর সাথে যোগাযোগ করুন।']);
        }

        return $next($request);
    }
}
