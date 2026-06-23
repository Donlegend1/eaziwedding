<?php
namespace App\Http\Controllers;

use App\Models\Wedding;
use App\Services\Payments\PaystackInitializeService;
use App\Services\Weddings\WeddingPublishService;
use Illuminate\Http\Request;
use App\Enums\payment\PaymentStatus;

class WeddingPublishController extends Controller
{
    public function publish(
        Request $request,
        Wedding $wedding,
        PaystackInitializeService $paystack,
        WeddingPublishService $publisher
    ) {
        if ($wedding->payment_status === PaymentStatus::SUCCESS->value && !$wedding->is_published) {
            $publisher->publish($wedding);

            return back()->with('success', 'Wedding published successfully.');
        }

        $plan = $request->input('plan', 'basic');
        $authorizationUrl = $paystack->initialize($wedding, $plan);

        return redirect($authorizationUrl);
    }

    public function notPublish()
    {
        return view('wedding.not-published');
    }
}
