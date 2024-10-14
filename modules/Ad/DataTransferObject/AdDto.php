<?php

namespace Modules\Ad\DataTransferObject;

use Illuminate\Support\Facades\DB;
use Modules\Auth\Entities\User;

class AdDto
{

    private int $estateID;
    private ?string $rentType = null;
    private ?string $paymentType = null;
    private ?string $furnitureType = null;
    private ?string $ownerRelation = null;
    private ?string $usage = null;
    public function __construct(
        private string $type,
        private ?string $price,
        private User $owner,
    ) {}
    public function setEstateID(int $estateID)
    {
        $this->estateID = $estateID;
        return $this;
    }
    public function toArray(): array
    {

        $data =  [
            'user_id'           => $this->owner->id,
            'owner_name'        => $this->owner->name,
            'owner_phone'       => $this->owner->phone,
            'type'              => $this->type,
            'estate_id'         => $this->estateID,
        ];

        $data['price'] = \floatval($this->price);
        if ($this->rentType)
            $data['rent_type'] = $this->rentType;
        if ($this->paymentType)
            $data['payment_type'] = $this->paymentType;
        if ($this->furnitureType)
            $data['furniture_type'] = $this->furnitureType;
        if ($this->ownerRelation)
            $data['owner_relation'] = $this->ownerRelation;
        if ($this->usage)
            $data['usage'] = $this->usage;
        return $data;
    }
    public function uniqueKeys(): array
    {
        return [
            'user_id' => $this->owner->id,
            'estate_id' => $this->estateID,
        ];
    }

    public function setRentType(?string $rentType = null)
    {
        $this->rentType = $rentType;
        return $this;
    }
    public function setPaymentType(?string $paymentType = null)
    {
        $this->paymentType = $paymentType;
        return $this;
    }
    public function setFurnitureType(?string $furnitureType = null)
    {
        $this->furnitureType = $furnitureType;
        return $this;
    }
    public function setOwnerRelation(?string $ownerRelation = null)
    {
        $this->ownerRelation = $ownerRelation;
        return $this;
    }
    public function setUsage(?string $usage = null)
    {
        $this->usage = $usage;
        return $this;
    }
    public function getOwner(): User
    {
        return $this->owner;
    }
}
