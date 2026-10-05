<?php

namespace App\Services\Common;

use App\Models\OtpCode;
use Carbon\Carbon;

class OtpService
{
    public const DEFAULT_OTP = '1111';

    public const EXPIRATION_MINUTES = 1;

    /**
     * Generate and store a new 4-digit OTP code ('1111') for an identifier.
     */
    public function generate(string $identifier, string $type = 'registration'): OtpCode
    {
        // Delete or invalidate existing active OTPs for this identifier and type
        OtpCode::where('identifier', $identifier)
            ->where('type', $type)
            ->delete();

        return OtpCode::create([
            'identifier' => $identifier,
            'code' => self::DEFAULT_OTP,
            'type' => $type,
            'expires_at' => Carbon::now()->addMinutes(self::EXPIRATION_MINUTES),
        ]);
    }

    /**
     * Verify an OTP code for a given identifier and type.
     */
    public function verify(string $identifier, string $code, string $type = 'registration'): bool
    {
        $otp = OtpCode::where('identifier', $identifier)
            ->where('code', $code)
            ->where('type', $type)
            ->whereNull('verified_at')
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (! $otp) {
            return false;
        }

        $otp->update(['verified_at' => Carbon::now()]);

        return true;
    }
}
