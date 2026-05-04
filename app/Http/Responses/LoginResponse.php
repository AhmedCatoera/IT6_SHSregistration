<?php

namespace App\Http\Responses;

use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): RedirectResponse
    {
        $account = $request->user();

        $url = match (true) {
            $account->isAdmin() => route('admin.dashboard'),
            $account->isRegistrar() => route('registrar.dashboard'),
            $account->isStudent() => route('student.dashboard'),
            default => '/',
        };

        return redirect()->intended($url);
    }
}
