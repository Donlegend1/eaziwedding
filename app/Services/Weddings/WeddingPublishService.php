<?php
namespace App\Services\Weddings;

use App\Models\Wedding;
use Exception;

class WeddingPublishService
{
    public function publish(Wedding $wedding): void
    {
        if (!$wedding->isPaid()) {
            throw new Exception('Payment not completed.');
        }

        $wedding->is_published = true;
        $wedding->save();
    }
}
