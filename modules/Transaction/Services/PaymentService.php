<?php

namespace Modules\Transaction\Services;

use Illuminate\Support\Facades\Http;

class PaymentService
{
    public function __construct()
    {
    }
    private function getToken()
    {
        return \config('transaction.mode') == 'sandbox' ? \config('transaction.sandbox.token') : \config('transaction.live.token');
    }
    private function getUrl()
    {
        return \config('transaction.mode') == 'sandbox' ? \config('transaction.sandbox.url') : \config('transaction.live.url');
    }
    public function initiate(float $amount)
    {
        // dd($this->getToken());
        return Http::withToken($this->getToken())
            ->post($this->getUrl() . '/v2/InitiatePayment', [
                "InvoiceAmount" => $amount,
                "CurrencyIso" => "SAR",
            ])->json();
    }
}
