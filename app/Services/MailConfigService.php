<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailConfigService
{
    public static function apply(): bool
    {
        $username = trim((string) Setting::get('mail_smtp_username', ''));
        $encryptedPassword = (string) Setting::get('mail_smtp_password', '');

        if ($username === '' || $encryptedPassword === '') {
            return false;
        }

        try {
            $password = Crypt::decryptString($encryptedPassword);
        } catch (\Throwable $e) {
            $password = $encryptedPassword;
        }

        if ($password === '') {
            return false;
        }

        $host = trim((string) Setting::get('mail_smtp_host', 'smtp.gmail.com')) ?: 'smtp.gmail.com';
        $port = (int) Setting::get('mail_smtp_port', 587) ?: 587;
        $encryption = trim((string) Setting::get('mail_smtp_encryption', 'tls'));
        if ($encryption === 'none' || $encryption === '') {
            $encryption = null;
        }

        $fromAddress = trim((string) Setting::get('mail_from_address', '')) ?: $username;
        $fromName = trim((string) Setting::get('mail_from_name', '')) ?: (string) Setting::get('site_name', config('app.name'));

        config([
            'mail.default'                 => 'smtp',
            'mail.mailers.smtp.host'       => $host,
            'mail.mailers.smtp.port'       => $port,
            'mail.mailers.smtp.encryption' => $encryption,
            'mail.mailers.smtp.username'   => $username,
            'mail.mailers.smtp.password'   => $password,
            'mail.from.address'            => $fromAddress,
            'mail.from.name'               => $fromName,
        ]);

        Mail::purge('smtp');

        return true;
    }

    public static function isConfigured(): bool
    {
        if (self::apply()) {
            return true;
        }

        $mailer = (string) config('mail.default');
        if ($mailer === 'log') {
            return true;
        }

        $host = (string) config('mail.mailers.smtp.host');
        $username = (string) config('mail.mailers.smtp.username');
        $password = (string) config('mail.mailers.smtp.password');

        return $host !== ''
            && $host !== 'mailpit'
            && $username !== ''
            && $username !== 'null'
            && $password !== ''
            && $password !== 'null';
    }

    public static function sendOtpEmail(string $toEmail, string $subject, string $html, string $otpCode): array
    {
        if (!self::isConfigured()) {
            if (app()->environment('local')) {
                Log::info("[LOCAL OTP PREVIEW] To: {$toEmail} | Code: {$otpCode}");
                return [
                    'ok'            => true,
                    'local_preview' => true,
                    'code'          => $otpCode,
                ];
            }

            return [
                'ok'      => false,
                'message' => 'Hệ thống chưa cấu hình Email SMTP gửi OTP. Vui lòng cấu hình trong Quản trị → Email & Google.',
            ];
        }

        try {
            Mail::send([], [], function ($message) use ($toEmail, $subject, $html) {
                $message->to($toEmail)
                    ->subject($subject)
                    ->html($html);
            });

            return [
                'ok'            => true,
                'local_preview' => false,
            ];
        } catch (\Throwable $e) {
            Log::error('MailConfigService::sendOtpEmail failed: ' . $e->getMessage());

            return [
                'ok'      => false,
                'message' => 'Không thể gửi email lúc này. Vui lòng kiểm tra lại cấu hình Email SMTP trong Quản trị!',
            ];
        }
    }
}
