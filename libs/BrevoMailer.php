<?php

class BrevoMailer {
    private const API_URL = 'https://api.brevo.com/v3/smtp/email';

    public static function sendPasswordResetEmail($toEmail, $toName, $resetLink) {
        $subject = 'Reset Password - Sistem Informasi Rumah Sakit';
        $htmlContent = '
            <div style="font-family: Segoe UI, Arial, sans-serif; max-width: 480px; margin: 0 auto;">
                <h2 style="color: #1e88e5;">Reset Password</h2>
                <p>Halo ' . htmlspecialchars($toName) . ',</p>
                <p>Kami menerima permintaan untuk mereset password akun Anda pada Sistem Informasi Rumah Sakit.</p>
                <p>Silakan klik tombol di bawah ini untuk membuat password baru. Tautan ini berlaku selama 1 jam.</p>
                <p style="text-align: center; margin: 30px 0;">
                    <a href="' . htmlspecialchars($resetLink) . '" style="background: #1e88e5; color: #fff; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600;">Reset Password</a>
                </p>
                <p>Jika Anda tidak meminta reset password, abaikan email ini.</p>
                <p style="color: #888; font-size: 12px;">' . htmlspecialchars($resetLink) . '</p>
            </div>
        ';

        return self::send($toEmail, $toName, $subject, $htmlContent);
    }

    private static function send($toEmail, $toName, $subject, $htmlContent) {
        $payload = [
            'sender' => [
                'name' => BREVO_SENDER_NAME,
                'email' => BREVO_SENDER_EMAIL,
            ],
            'to' => [
                ['email' => $toEmail, 'name' => $toName],
            ],
            'subject' => $subject,
            'htmlContent' => $htmlContent,
        ];

        $ch = curl_init(self::API_URL);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'Content-Type: application/json',
                'api-key: ' . BREVO_API_KEY,
            ],
            CURLOPT_TIMEOUT => 15,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            error_log('BrevoMailer cURL error: ' . $curlError);
            return false;
        }

        if ($httpCode < 200 || $httpCode >= 300) {
            error_log('BrevoMailer API error (' . $httpCode . '): ' . $response);
            return false;
        }

        return true;
    }
}
