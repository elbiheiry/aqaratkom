<?php

namespace Modules\Transaction\Services;

use App\Exceptions\TransactionIsPaidException;
use Modules\Transaction\DTO\PaymentAmountDTO;
use Modules\Transaction\DTO\PaymentDTO;
use Modules\Transaction\Entities\Transaction;
use Modules\Transaction\Enums\PaymentTypeEnum;

class TransactionsService
{
    public function getAll(int $userID, string $status)
    {
        if ($status == 'all')
            $status = null;
        return Transaction::query()
            ->select([
                'uuid', 'status', 'amount',
                'service_type', 'created_at', 'paid_package_id',
                'paid_package_type', 'payment_method',
                'subtotal_before_discount',
                'subtotal_after_discount',
                'vat', 'coupon_discount',
            ])
            ->with(['paidPackage'])
            ->where('user_id', $userID)
            ->statusFilter($status)
            ->latest('id')
            ->paginate(15);
    }
    public function getPrePaid(int $userID)
    {
        return Transaction::query()
            ->select([
                'uuid', 'status', 'amount', 'service_type', 'created_at', 'paid_package_id',
                'paid_package_type', 'payment_method',
                'subtotal_before_discount',
                'subtotal_after_discount',
                'vat', 'coupon_discount',
            ])
            ->with(['paidPackage'])
            ->where('user_id', $userID)
            ->statusFilter('pending')
            ->whereIn('service_type', [
                PaymentTypeEnum::BuyRentPrice->value,
                PaymentTypeEnum::AdvertisingLicense->value,
                PaymentTypeEnum::EstateRequest->value
            ])
            ->latest('id')
            ->paginate(15);
    }

    public function getByID(string $uuid)
    {
        return Transaction::query()
            ->where('uuid', $uuid)
            ->with(['paidPackage:id,title'])
            ->firstOrFail();
    }
    public function pay(string $uuid)
    {
        $transaction = Transaction::query()
            ->where('uuid', $uuid)
            ->firstOrFail();
        if ($transaction->status == 'approved') {
            throw new TransactionIsPaidException();
        }
        $paymentService = new PaymentService();

        $paymentAmountDTO  = new PaymentAmountDTO($transaction->amount, \request()->get('coupon', $transaction->coupon_code));
        $paymentDto = new PaymentDTO(
            $transaction->customer_name,
            $transaction->customer_phone,
            auth()->user()->email,
            $transaction->service_type,
            request()->get('payment_method', $transaction->payment_method),
            auth()->user(),
            $paymentAmountDTO
        );
        return $paymentService->createPaymentLink($paymentDto, $transaction);
    }
}