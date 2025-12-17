<?php
namespace App\Services\Weddings;

use App\Enums\payment\PaymentStatus;
use App\Models\Wedding;
use Exception;

class WeddingPublishService
{
    public function publish(Wedding $wedding): void
    {
        if ($wedding->payment_status !== PaymentStatus::SUCCESS->value) {
            throw new Exception('Payment not completed.');
        }

        $wedding->update([
            'is_published' => true,
        ]);
    }
}
