<?php

namespace Modules\EstateRequest\Services;

use Modules\EstateRequest\Dto\EstateRequestFilterDto;
use Modules\EstateRequest\Dto\EstateRequestStoreDto;
use Modules\EstateRequest\Entities\EstateRequest;
use Modules\Setting\Services\SettingsService;
use Modules\Transaction\DTO\PaymentAmountDTO;
use Modules\Transaction\DTO\PaymentDTO;
use Modules\Transaction\Enums\PaymentTypeEnum;
use Modules\Transaction\Services\PaymentService;
use Modules\Transaction\Services\TransactionsService;

class EstateRequestService
{
    public function __construct()
    {
        //
    }
    public function create(EstateRequestStoreDto $storeDto)
    {
        $request = EstateRequest::create($storeDto->toArray());
        $paymentData = [
            'link' => '',
            'paid' => true,
        ];
        if ($request->is_paid_request) {
            $paymentData = $this->createInvoice(
                $request,
                $storeDto->getCoupon(),
                $storeDto->getPaymentMethod()
            );
        } else {
            $request->update(['payment_status' => 'approved']);
        }
        return [
            'request' => $request,
            'paymentData' => $paymentData
        ];
    }
    public function get(EstateRequestFilterDto $filterDto)
    {
        return EstateRequest::query()
            ->with(['user:id,name', 'city:id,name', 'category:id,name'])
            ->userFilter($filterDto->userID)
            ->statusFilter($filterDto->status)
            ->paymentStatusFilter($filterDto->paymentStatus)
            ->typeFilter($filterDto->type)
            ->categoryFilter($filterDto->categoryID)
            ->cityFilter($filterDto->cityID)
            ->requestTypeFilter($filterDto->requestType)
            ->latest('id')
            ->paginate();
    }
    public function createInvoice(EstateRequest $request, $coupon = null, $paymentMethod = 2)
    {
        $price = SettingsService::getSingle('estate_request', 'estate_request_price');
        $amountDto = new PaymentAmountDTO($price['value'], $coupon);
        $paymentService = new PaymentService();
        $paymentDto = new PaymentDTO(
            auth()->user()->name,
            auth()->user()->phone,
            auth()->user()->email,
            PaymentTypeEnum::EstateRequest,
            $paymentMethod,
            $request,
            $amountDto,
        );
        return $paymentService->createLink($paymentDto);
    }

    public function payInvoice(EstateRequest $request)
    {
        $transaction = $request->requestInvoice;
        abort_if(is_null($transaction), 404);
        $transactionService = new TransactionsService();
        return $transactionService->pay($transaction->uuid);
    }
}