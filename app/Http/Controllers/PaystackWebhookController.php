<?php

namespace App\Http\Controllers;

use App\Models\Wedding;
use App\Services\Payments\CompletePaymentService;
use App\Services\Payments\PaystackVerifyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaystackWebhookController extends Controller
{
    public function callback(Request $request, PaystackVerifyService $verify, CompletePaymentService $complete)
    {
        try {
            $reference = $request->query('reference');

            if (!$reference) {
                return redirect('/home')->with('error', 'Payment reference not found.');
            }

            $paymentData = $verify->verify($reference);

            if (!($paymentData['status'] ?? false) || ($paymentData['data']['status'] ?? null) !== 'success') {
                return redirect('/home')->with('error', 'Payment verification failed.');
            }

            $wedding = $complete->complete($paymentData['data']);

            return redirect()->route('weddings.edit', $wedding->slug)
                ->with('success', 'Payment completed successfully!');
        } catch (\Exception $e) {
            Log::error('Paystack callback error: '.$e->getMessage(), [
                'request' => $request->all(),
            ]);

            return redirect('/home')->with('error', 'We could not confirm this payment. Please contact support.');
        }
    }

    public function webhook(Request $request, CompletePaymentService $complete)
    {
        $secret = config('services.paystack.secret');
        $signature = $request->header('x-paystack-signature');
        $computed = hash_hmac('sha512', $request->getContent(), (string) $secret);

        if (!$signature || !hash_equals($computed, $signature)) {
            return response()->json(['message' => 'Invalid signature.'], 401);
        }

        $payload = $request->all();

        if (($payload['event'] ?? null) !== 'charge.success') {
            return response()->json(['message' => 'Ignored'], 200);
        }

        try {
            $complete->complete($payload['data'] ?? []);
        } catch (\Exception $e) {
            Log::error('Paystack webhook error: '.$e->getMessage(), [
                'payload' => $payload,
            ]);

            return response()->json(['message' => 'Unable to process webhook.'], 422);
        }

        return response()->json(['message' => 'Webhook processed.'], 200);
    }
}
