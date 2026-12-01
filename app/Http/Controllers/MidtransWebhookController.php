<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request, PaymentService $payments)
    {
        $n = $request->all();

        foreach (['order_id', 'status_code', 'gross_amount', 'signature_key', 'transaction_status'] as $k) {
            if (! isset($n[$k])) {
                return response('Bad request', 400);
            }
        }

        // Verifikasi signature: sha512(order_id + status_code + gross_amount + ServerKey)
        $expected = hash('sha512', $n['order_id'] . $n['status_code'] . $n['gross_amount'] . config('midtrans.server_key'));

        if (! hash_equals($expected, (string) $n['signature_key'])) {
            return response('Invalid signature', 403);
        }

        $pay = $payments->proses($n);

        return $pay ? response('OK', 200) : response('Not found', 404);
    }
}
