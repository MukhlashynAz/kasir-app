<?php

namespace App\Services;

use App\Models\PasswordSetupToken;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PasswordSetupService
{
    public function createToken(User $user): string
    {
        PasswordSetupToken::where('user_id', $user->id)
            ->whereNull('used_at')
            ->delete();

        $token = Str::random(64);

        PasswordSetupToken::create([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $token),
            'expires_at' => now()->addHours(48),
        ]);

        return $token;
    }

    public function findValidToken(string $token): ?PasswordSetupToken
    {
        $tokenHash = hash('sha256', $token);

        return PasswordSetupToken::where('token_hash', $tokenHash)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->first();
    }

    public function markAsUsed(PasswordSetupToken $passwordSetupToken): void
    {
        $passwordSetupToken->update([
            'used_at' => now(),
        ]);
    }
}