<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;

class VerificationCodeService
{
    public const CODE_TTL_SECONDS = 180;
    public const MAX_SENT_CODES = 3;

    public function issue(User $user): string
    {
        $code = (string) random_int(100000, 999999);

        $user->forceFill([
            'token_verificacion' => $code,
            'verification_expires_at' => now()->addSeconds(self::CODE_TTL_SECONDS),
            'last_verification_sent_at' => now(),
            'verification_attempts' => ((int) $user->verification_attempts) + 1,
        ])->save();

        return $code;
    }

    public function status(User $user): array
    {
        $expiresAt = $user->verification_expires_at;
        $secondsLeft = 0;

        if ($expiresAt instanceof Carbon) {
            $secondsLeft = max(0, now()->diffInSeconds($expiresAt, false));
        }

        $attemptsUsed = (int) $user->verification_attempts;
        $attemptsLeft = max(0, self::MAX_SENT_CODES - $attemptsUsed);
        $canResend = $secondsLeft === 0 && $attemptsLeft > 0;

        return [
            'expiresAt' => $expiresAt,
            'secondsLeft' => $secondsLeft,
            'attemptsUsed' => $attemptsUsed,
            'attemptsLeft' => $attemptsLeft,
            'canResend' => $canResend,
            'isExpired' => $secondsLeft === 0,
        ];
    }

    public function canIssueAnotherCode(User $user): bool
    {
        return (int) $user->verification_attempts < self::MAX_SENT_CODES;
    }

    public function isValid(User $user, string $code): bool
    {
        if (! $user->verification_expires_at || now()->greaterThan($user->verification_expires_at)) {
            return false;
        }

        $currentToken = (string) $user->token_verificacion;

        return $currentToken !== '' && hash_equals($currentToken, trim($code));
    }

    public function markVerified(User $user): void
    {
        $user->forceFill([
            'verificado' => true,
            'token_verificacion' => null,
            'verification_expires_at' => null,
            'last_verification_sent_at' => null,
        ])->save();
    }
}
