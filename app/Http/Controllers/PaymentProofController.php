<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Streams a customer's payment proof from the private disk, for staff only. */
class PaymentProofController extends Controller
{
    public function show(Payment $payment): StreamedResponse
    {
        abort_unless(auth()->user()?->role?->isStaff(), 403);
        abort_unless($payment->proof_path && Storage::disk('local')->exists($payment->proof_path), 404);

        return Storage::disk('local')->response($payment->proof_path);
    }
}
