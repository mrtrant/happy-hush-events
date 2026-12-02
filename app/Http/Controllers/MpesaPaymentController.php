<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Itsmurumba\Mpesa\Mpesa;

class MpesaPaymentController extends Controller
{
    public function initiateStkPush(Request $request, int $invoiceId)
    {
        $invoice = Invoice::findOrFail($invoiceId);

        $validated = $request->validate([
            'phone' => [
                'required',
                'string',
                'regex:/^(?:\+?254|0)?[17]\d{8}$/',
            ],
        ]);

        $phone = preg_replace(
            '/^(?:\+?254|0)/',
            '254',
            $validated['phone']
        );

        $amount = (int) round((float) $invoice->total_amount);

        $mpesa = new Mpesa();

        $response = $mpesa->expressPayment(
            $amount,
            $phone,
            'HappyHushEvents',
            "Payment for Invoice {$invoice->invoice_number}"
        );

        return back()->with(
            'success',
            'STK Push request submitted. Check your phone for the PIN prompt.'
        );
    }
}
