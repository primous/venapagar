<?php

namespace App\Actions;

use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class GenerateInvoicePdfAction
{
    public function download(Invoice $invoice): Response
    {
        $invoice->loadMissing('order.items');

        $pdf = Pdf::loadView('pdf.invoice', [
            'invoice' => $invoice,
            'order' => $invoice->order,
        ]);

        return $pdf->download($invoice->invoice_number.'.pdf');
    }
}
