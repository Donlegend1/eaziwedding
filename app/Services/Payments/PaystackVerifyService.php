<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Http;

class PaystackVerifyService
{
    public function verify(string $reference): array
    {
        $response = Http::withToken(config('services.paystack.secret'))
            ->get("https://api.paystack.co/transaction/verify/{$reference}");

        if (!$response->ok()) {
            throw new \Exception('Failed to connect to Paystack.');
        }

        $data = $response->json();

        if (!isset($data['status'], $data['data'])) {
            throw new \Exception('Invalid response from Paystack.');
        }

        return $data;
    }
}
