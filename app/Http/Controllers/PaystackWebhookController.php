<?php
namespace App\Http\Controllers;

use App\Models\Wedding;
use App\Services\Payments\PaystackVerifyService;
use Illuminate\Http\Request;
use App\Enums\payment\PaymentStatus;
use Illuminate\Support\Facades\Log;

class PaystackWebhookController extends Controller
{
    public function handle(Request $request, PaystackVerifyService $verify)
    {
        try {
            $reference = $request->query('reference');

            if (!$reference) {
                return redirect()->back()->with('error', 'Payment reference not found.');
            }

            $paymentData = $verify->verify($reference);

            if (!isset($paymentData['status'], $paymentData['data'])) {
                throw new \Exception('Invalid response from Paystack.');
            }

            if ($paymentData['status'] && $paymentData['data']['status'] === 'success') {
                $weddingId = $paymentData['data']['metadata']['wedding_id'] ?? null;
                $plan = $paymentData['data']['metadata']['plan'] ?? 'basic';

                if (!$weddingId) {
                    throw new \Exception('Wedding ID not found in payment metadata.');
                }

                $wedding = Wedding::find($weddingId);

                if (!$wedding) {
                    throw new \Exception("Wedding with ID {$weddingId} not found.");
                }

                $wedding->payment_status = PaymentStatus::SUCCESS->value;
                $wedding->plan = $plan;
                $wedding->save();

                return redirect()->route('weddings.edit', $wedding->slug)
                    ->with('success', 'Payment completed successfully!');
            }

            return redirect()->back()->with('error', 'Payment verification failed.');

        } catch (\Exception $e) {

            Log::error('Paystack callback error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all(),
            ]);

            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
}
