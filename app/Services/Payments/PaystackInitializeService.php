<?php
namespace App\Services\Payments;

use App\Models\Wedding;
use Illuminate\Support\Facades\Http;

class PaystackInitializeService
{
    public function initialize(Wedding $wedding, string $plan = 'basic'): string
    {
        $amount = $plan === 'premium' ? 15000 : 10000;

        $response = Http::withToken(config('services.paystack.secret'))
            ->post('https://api.paystack.co/transaction/initialize', [
                'email' => auth()->user()->email,
                'amount' => $amount * 100, // kobo
                'callback_url' => route('paystack.webhook', $wedding->id),
                'metadata' => [
                    'wedding_id' => $wedding->id,
                    'plan' => $plan,
                ],
            ]);

        return $response->json()['data']['authorization_url'];
    }
}
