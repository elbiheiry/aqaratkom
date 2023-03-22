<?php

namespace Modules\Ad\DataTransferObject;

use Modules\Auth\Entities\User;

class AdDto
{
    private int $estateID;
    public function __construct(
        private string $type,
        private ?string $price,
        private User $owner,
    ) {
    }
    public function setEstateID(int $estateID)
    {
        $this->estateID = $estateID;
        return $this;
    }
    public function toArray(): array
    {
        return [
            'user_id'           => $this->owner->id,
            'owner_name'        => $this->owner->name,
            'owner_phone'       => $this->owner->phone,
            'type'              => $this->type,
            'estate_id'         => $this->estateID,
            'price'             => $this->type == 'rent' ? $this->price : \intval(request()->get('price_of_meters')) * \intval(request()->get('estate')['area']),
            'price_of_meters'   => $this->type == 'sell' ? request()->get('price_of_meters') : 0,
        ];
    }
    public function uniqueKeys(): array
    {
        return [
            'user_id' => $this->ownerID,
            'estate_id' => $this->estateID,
        ];
    }
}