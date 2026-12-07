<?php

namespace App\Services\Payments;

use App\Enums\payment\PaymentStatus;
use App\Models\Payment;
use App\Models\Wedding;
use Illuminate\Support\Facades\Http;

class PaystackInitializeService
{
    public function initialize(Wedding $wedding, string $plan = 'basic'): string
    {
        $plan = $plan === 'premium' ? 'premium' : 'basic';
        $amount = $plan === 'premium' ? 15000 : 10000;

        $response = Http::withToken(config('services.paystack.secret'))
            ->post('https://api.paystack.co/transaction/initialize', [
                'email' => auth()->user()->email,
                'amount' => $amount * 100,
                'callback_url' => route('paystack.callback'),
                'metadata' => [
                    'wedding_id' => $wedding->id,
                    'plan' => $plan,
                ],
            ]);

        $payload = $response->json();

        if (!$response->ok() || empty($payload['data']['authorization_url'])) {
            throw new \Exception('Unable to start payment. Please try again.');
        }

        Payment::updateOrCreate(
            ['reference' => $payload['data']['reference']],
            [
                'wedding_id' => $wedding->id,
                'user_id' => auth()->id(),
                'amount' => $amount,
                'plan' => $plan,
                'status' => PaymentStatus::PENDING->value,
            ]
        );

        return $payload['data']['authorization_url'];
    }
}
