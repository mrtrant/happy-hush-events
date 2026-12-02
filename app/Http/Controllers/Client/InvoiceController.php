<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Contracts\View\View;

class InvoiceController extends Controller
{
    public function show(Invoice $invoice): View
    {
        // Ensure the authenticated client owns this invoice.
        abort_unless(
            $invoice->client()
                ->where('user_id', auth()->id())
                ->exists(),
            403
        );

        $invoice->load([
            'items.service',
            'client.user',
            'booking',
            'quotation',
            'payments.paymentMethod',
        ]);

        return view('client.invoices.show', [
            'invoice' => $invoice,
        ]);
    }
}
