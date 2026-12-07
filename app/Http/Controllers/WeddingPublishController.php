<?php
namespace App\Http\Controllers;

use App\Models\Wedding;
use App\Services\Payments\PaystackInitializeService;
use App\Services\Weddings\WeddingPublishService;
use Illuminate\Http\Request;

class WeddingPublishController extends Controller
{
    public function publish(
        Request $request,
        Wedding $wedding,
        PaystackInitializeService $paystack,
        WeddingPublishService $publisher
    ) {
        if ($wedding->isPaid() && !$wedding->is_published) {
            $publisher->publish($wedding);

            return back()->with('success', 'Wedding published successfully.');
        }

        $plan = $request->input('plan', 'basic');
        if (!in_array($plan, ['basic', 'premium'], true)) {
            $plan = 'basic';
        }

        try {
            $authorizationUrl = $paystack->initialize($wedding, $plan);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect($authorizationUrl);
    }

    public function notPublish()
    {
        return view('wedding.not-published');
    }
}
