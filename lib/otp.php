<?php

require_once __DIR__ . '/../config.php';

function formatPhone(string $phone): string
{
    $phone = preg_replace('/\D/', '', $phone);

    if (str_starts_with($phone, '0')) {
        $phone = '62' . substr($phone, 1);
    }

    if (!str_starts_with($phone, '62')) {
        $phone = '62' . $phone;
    }

    return $phone;
}

function sendOTPWhatsApp(string $phone, string $otp): array
{
    if (env('OTP_DEMO_MODE', '0') === '1') {
        return [
            'success' => true,
            'message' => 'Mode demo: OTP ditampilkan di layar',
            'target' => formatPhone($phone),
            'demo_otp' => $otp,
        ];
    }

    $token = env('FONNTE_TOKEN');
    if ($token === '' || $token === 'API_FONNTE_ANDA') {
        return [
            'success' => false,
            'message' => 'Token Fonnte belum dikonfigurasi di .env',
            'target' => formatPhone($phone),
        ];
    }

    $message = "Kode OTP UAS KTE Anda: $otp";
    $target = formatPhone($phone);

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://api.fonnte.com/send',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => [
            'target' => $target,
            'message' => $message,
        ],
        CURLOPT_HTTPHEADER => [
            "Authorization: $token",
        ],
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 30,
    ]);

    $response = curl_exec($curl);
    $curlErrno = curl_errno($curl);
    $curlError = curl_error($curl);
    curl_close($curl);

    if ($curlErrno !== 0) {
        return [
            'success' => false,
            'message' => 'Gagal terhubung ke server WhatsApp: ' . $curlError,
            'target' => $target,
        ];
    }

    $data = json_decode($response, true) ?? [];

    if (($data['status'] ?? false) === true) {
        return ['success' => true, 'message' => "OTP dikirim ke WhatsApp $target", 'target' => $target];
    }

    $reason = $data['reason'] ?? 'Gagal mengirim pesan WhatsApp';

    if (str_contains(strtolower($reason), 'disconnect')) {
        $reason = 'Device Fonnte terputus. Buka dashboard Fonnte lalu scan ulang QR Code WhatsApp.';
    }

    return ['success' => false, 'message' => $reason, 'target' => $target, 'raw' => $response];
}

function generateOtp(): string
{
    return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
}

function maskPhone(string $phone): string
{
    $phone = formatPhone($phone);

    if (strlen($phone) < 8) {
        return $phone;
    }

    return substr($phone, 0, 4) . '****' . substr($phone, -4);
}
