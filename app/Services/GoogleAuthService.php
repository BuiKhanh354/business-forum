<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;

class GoogleAuthService
{
    public static function getClientId(): string
    {
        $fromSetting = trim((string) Setting::get('google_client_id', ''));
        if ($fromSetting !== '') {
            return $fromSetting;
        }

        return trim((string) env('GOOGLE_CLIENT_ID', ''));
    }

    public static function getClientSecret(): string
    {
        $encrypted = trim((string) Setting::get('google_client_secret', ''));
        if ($encrypted !== '') {
            try {
                return trim((string) Crypt::decryptString($encrypted));
            } catch (\Throwable $e) {
                return $encrypted;
            }
        }

        return trim((string) env('GOOGLE_CLIENT_SECRET', ''));
    }

    public static function isConfigured(): bool
    {
        return self::getClientId() !== '' && self::getClientSecret() !== '';
    }
}
