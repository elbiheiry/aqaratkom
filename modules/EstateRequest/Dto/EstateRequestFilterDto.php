<?php

namespace Modules\EstateRequest\Dto;


class EstateRequestFilterDto
{
    /**
scopeUserFilter
scopeStatusFilter
scopePaymentStatusFilter
scopeTypeFilter
scopeCategoryFilter
scopeCityFilter
scopeRequestTypeFilter
     */
    public ?int $userID = null;
    public ?string $status = null;
    public ?string $paymentStatus = null;
    public ?string $type = null;
    public ?int $categoryID = null;
    public ?int $cityID = null;
    public ?int $requestType = null;

    public function setUserID(?int $userID = null)
    {
        $this->userID = $userID;
        return $this;
    }

    public function setStatus(?string $status = null)
    {
        $this->status = $status;
        return $this;
    }

    public function setPaymentStatus(?string $paymentStatus = null)
    {
        $this->paymentStatus = $paymentStatus;
        return $this;
    }

    public function setType(?string $type = null)
    {
        $this->type = $type;
        return $this;
    }

    public function setCategoryID(?int $categoryID = null)
    {
        $this->categoryID = $categoryID;
        return $this;
    }

    public function setCityID(?int $cityID = null)
    {
        $this->cityID = $cityID;
        return $this;
    }

    public function setRequestType(?int $requestType = null)
    {
        $this->requestType = $requestType;
        return $this;
    }
}