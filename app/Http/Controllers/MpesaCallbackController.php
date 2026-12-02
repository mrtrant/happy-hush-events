<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Invoice;
use App\Models\Payment;

class MpesaCallbackController extends Controller
{
    public function handleCallback(Request $request)
    {
        Log::info('M-Pesa Callback Data:', $request->all());

        $stkCallback = $request->input('Body.stkCallback');

        if (!$stkCallback) {
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Invalid payload'], 400);
        }

        $resultCode = $stkCallback['ResultCode'];
        $checkoutRequestID = $stkCallback['CheckoutRequestID'];

        if ($resultCode == 0) {
            $metaData = $stkCallback['CallbackMetadata']['Item'];
            $amount = null;
            $mpesaReceiptNumber = null;
            $phoneNumber = null;

            foreach ($metaData as $item) {
                if ($item['Name'] === 'Amount') $amount = $item['Value'];
                if ($item['Name'] === 'MpesaReceiptNumber') $mpesaReceiptNumber = $item['Value'];
                if ($item['Name'] === 'PhoneNumber') $phoneNumber = $item['Value'];
            }

            $invoice = Invoice::where('mpesa_checkout_id', $checkoutRequestID)->first();

            if ($invoice) {
                $invoice->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);

                Payment::create([
                    'invoice_id' => $invoice->id,
                    'client_id' => $invoice->client_id,
                    'transaction_reference' => $mpesaReceiptNumber,
                    'amount' => $amount,
                    'payment_method' => 'M-Pesa',
                    'status' => 'completed',
                    'phone_number' => $phoneNumber,
                ]);

                Log::info("Invoice #{$invoice->invoice_number} successfully paid via M-Pesa ($mpesaReceiptNumber)");
            }
        } else {
            Log::warning("M-Pesa Payment failed for Checkout ID: {$checkoutRequestID}. ResultCode: {$resultCode}");
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }
}
