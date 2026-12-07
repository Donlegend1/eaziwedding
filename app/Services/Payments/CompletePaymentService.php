<?php

namespace App\Services\Payments;

use App\Enums\payment\PaymentStatus;
use App\Models\Payment;
use App\Models\Wedding;

class CompletePaymentService
{
    public function complete(array $paystackData): Wedding
    {
        $reference = $paystackData['reference'] ?? null;
        $metadata = $paystackData['metadata'] ?? [];
        $weddingId = $metadata['wedding_id'] ?? null;
        $plan = in_array($metadata['plan'] ?? 'basic', ['basic', 'premium'], true)
            ? $metadata['plan']
            : 'basic';

        $wedding = $weddingId
            ? Wedding::find($weddingId)
            : Payment::where('reference', $reference)->first()?->wedding;

        if (!$wedding) {
            throw new \Exception('Wedding not found for this payment.');
        }

        $amount = isset($paystackData['amount'])
            ? (int) round($paystackData['amount'] / 100)
            : ($plan === 'premium' ? 15000 : 10000);

        $payment = Payment::updateOrCreate(
            ['reference' => $reference ?: 'pay-'.$wedding->id.'-'.now()->timestamp],
            [
                'wedding_id' => $wedding->id,
                'user_id' => $wedding->user_id,
                'amount' => $amount,
                'plan' => $plan,
                'status' => PaymentStatus::SUCCESS->value,
                'channel' => $paystackData['channel'] ?? null,
                'paid_at' => now(),
                'metadata' => $metadata,
            ]
        );

        $wedding->payment_status = PaymentStatus::SUCCESS->value;
        $wedding->plan = $payment->plan;
        $wedding->save();

        return $wedding->fresh();
    }
}
