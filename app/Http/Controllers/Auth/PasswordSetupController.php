<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\PasswordSetupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordSetupController extends Controller
{
    public function __construct(
        private PasswordSetupService $passwordSetupService
    ) {
    }

    public function create(string $token)
    {
        $passwordSetupToken = $this->passwordSetupService
            ->findValidToken($token);

        if (!$passwordSetupToken) {
            abort(403, 'Link invitation tidak valid atau sudah kedaluwarsa.');
        }

        return view('auth.password-setup', [
            'token' => $token,
            'user' => $passwordSetupToken->user,
        ]);
    }

    public function store(Request $request, string $token)
    {
        $passwordSetupToken = $this->passwordSetupService
            ->findValidToken($token);

        if (!$passwordSetupToken) {
            abort(403, 'Link invitation tidak valid atau sudah kedaluwarsa.');
        }

        $validated = $request->validate([
            'password' => [
                'required',
                'confirmed',
                Password::defaults(),
            ],
        ]);

        $user = $passwordSetupToken->user;

        $user->update([
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        $this->passwordSetupService
            ->markAsUsed($passwordSetupToken);

        return redirect()
            ->route('login')
            ->with(
                'status',
                'Password berhasil dibuat. Silakan login.'
            );
    }
}