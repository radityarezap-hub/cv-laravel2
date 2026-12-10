<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class EnsureAuthenticatedSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $email = $request->session()->get('email');

        if (! is_string($email) || $email === '') {
            return redirect()->route('login');
        }

        $account = User::query()->where('email', Str::lower(trim($email)))->first();

        if ($account === null) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        $request->attributes->set('account', $account);

        return $next($request);
    }
}
