<?php

namespace Modules\Transaction\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Modules\Transaction\DTO\PaymentDTO;
use Modules\Transaction\Entities\Transaction;
use Illuminate\Support\Str;
use Modules\Transaction\Services\Handlers\BasePaymentHandler;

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
        $response =  Http::withToken($this->getToken())
            ->post($this->getUrl() . '/v2/InitiatePayment', [
                "InvoiceAmount" => $amount,
                "CurrencyIso" => "SAR",
            ]);
        if (!$response->ok())
            throw new \Exception('Error in initiating payment');
        $response = $response->json();
        if ($response['IsSuccess'] != true) {
            throw new \Exception($response['Message']);
        }

        return
            \collect($response['Data']['PaymentMethods'])->filter(function ($item) {
                return $item['PaymentCurrencyIso'] == 'SAR';
            })->map(function ($item) {
                return [
                    'id' => $item['PaymentMethodId'],
                    'name' => $item['PaymentMethodAr'],
                    'logo' => $item['ImageUrl'],
                ];
            })->toArray();
    }
    public function createLink(PaymentDTO $dto)
    {

        return DB::transaction(function () use ($dto) {

            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'service_type' => $dto->paymentType,
                'customer_name' => $dto->customerName,
                'customer_phone' => $dto->customerPhone,
                'amount' => $dto->paymentAmountDTO->calculateTotal(),
                'transaction_id' => Str::random(10),
                'uuid' => Str::uuid(),
                'payment_method' => $dto->paymentMethodId,
                'transactionable_id' => $dto->model->id,
                'transactionable_type' => \get_class($dto->model),
                'coupon_id' => $dto->paymentAmountDTO->coupon?->id,
                'coupon_code' => $dto->paymentAmountDTO->coupon?->code,
                'coupon_discount' => $dto->paymentAmountDTO->calculateDiscount(),
                'subtotal_before_discount' => $dto->paymentAmountDTO->amount,
                'subtotal_after_discount' => $dto->paymentAmountDTO->calculateAfterDiscount(),
                'vat' => $dto->paymentAmountDTO->calculateVat(),

            ]);
            if ($dto->paidPackage) {
                $transaction->update([
                    'paid_package_id' => $dto->paidPackage->id,
                    'paid_package_type' => get_class($dto->paidPackage),
                ]);
            }
            if ($transaction->amount == 0) {
                $transaction->update([
                    'status' => 'approved',
                ]);
                $handler = BasePaymentHandler::make($transaction->service_type);
                $handler->handle($transaction);
            }
            $response =  Http::withToken($this->getToken())
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($this->getUrl() . '/v2/ExecutePayment', [
                    "CustomerName" => $dto->customerName,
                    "InvoiceValue" => (float)$dto->paymentAmountDTO->calculateTotal(),
                    "DisplayCurrencyIso" => "SAR",
                    "PaymentMethodId" => $dto->paymentMethodId,
                    "CallBackUrl" => route('success-payment'),
                    "ErrorUrl" => route('failed-payment'),
                    "Language" => "AR",
                    "UserDefinedField" => $transaction->uuid,
                    'MobileCountryCode' => '+966',
                    "CustomerMobile" => \str_replace('+966', $dto->customerPhone, ''),
                    // "InvoiceItems" => [
                    //     [
                    //         "ItemName" => $dto->paymentType,
                    //         "Quantity" => (float)1,
                    //         "UnitPrice" => $dto->amount,
                    //     ]
                    // ],
                ]);

            if (!$response->ok())
                throw new \Exception('Error in executing payment');
            $response = $response->json();
            if ($response['IsSuccess'] != true) {
                throw new \Exception($response['Message']);
            }
            $transaction->update([
                'init_data' => json_encode($response),
                'transaction_id' => $response['Data']['InvoiceId'],
            ]);
            return $response['Data']['PaymentURL'];
            // return $response;
        });
    }
    public function checkPayment(string $paymentID, string $id): bool
    {
        // GetPaymentStatus
        $response =  Http::withToken($this->getToken())
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])->post($this->getUrl() . '/v2/ExecutePayment', [
                "Key" => $paymentID,
                "KeyType" => "PaymentId",
            ]);
        if (!$response->ok())
            throw new \Exception('Error in executing payment');
        $response = $response->json();
        if ($response['IsSuccess'] != true) {
            throw new \Exception($response['Message']);
        }
        $transaction = Transaction::where('uuid', $response['Data']['UserDefinedField'])->first();
        if (!$transaction)
            throw new \Exception('Transaction not found');
        DB::transaction(function () use ($response, $transaction, $paymentID, $id) {
            $transaction->update([
                'status' => $response['Data']['InvoiceStatus'] == 'Paid' ? 'approved' : 'canceled',
                'inquiry_data' => json_encode($response),
                'response_data' => json_encode([
                    'paymentId' => $paymentID,
                    'Id' => $id,
                ]),
            ]);
            $handler = BasePaymentHandler::make($transaction->service_type);
            $handler->handle($transaction->transactionable);
        });
        //executing handler
        return $response['Data']['InvoiceStatus'] == 'Paid';
    }
}
