<?php
namespace App\Services\Payments;

use App\Models\Wedding;
use Illuminate\Support\Facades\Http;

class PaystackInitializeService
{
    public function initialize(Wedding $wedding): string
    {
        $response = Http::withToken(config('services.paystack.secret'))
            ->post('https://api.paystack.co/transaction/initialize', [
                'email' => auth()->user()->email,
                'amount' => 5000 * 100, // kobo
                'callback_url' => route('paystack.webhook', $wedding->id),
                'metadata' => [
                    'wedding_id' => $wedding->id,
                ],
            ]);

        return $response->json()['data']['authorization_url'];
    }
}
