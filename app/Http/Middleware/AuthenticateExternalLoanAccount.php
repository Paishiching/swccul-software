<?php

namespace App\Http\Middleware;

use App\Models\ExternalLoanAccount;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateExternalLoanAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        $accountId = $request->session()->get('external_loan_account_id');
        if (!$accountId || !ExternalLoanAccount::whereKey($accountId)->exists()) {
            $request->session()->forget('external_loan_account_id');
            return redirect()->route('external-loans.login');
        }

        return $next($request);
    }
}
