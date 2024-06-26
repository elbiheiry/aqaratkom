<?php

namespace Modules\Ad\DataTransferObject;

use Illuminate\Support\Facades\DB;
use Modules\Auth\Entities\User;

class AdDto
{

    private int $estateID;

    private int $categoryID;
    private ?float $area;
    private ?int $adTypeID = null;

    private ?string $userPrice = null;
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

        $data =  [
            'user_id'           => $this->owner->id,
            'owner_name'        => $this->owner->name,
            'owner_phone'       => $this->owner->phone,
            'type'              => $this->type,
            // 'ad_type_id'        => $this->adTypeID,
            'estate_id'         => $this->estateID,

            // 'license_number' => $this->licenseNumber,
        ];


        // $categoryID = request()->get('estate')['category'];

        if ($this->type == 'sell' && $this->isPriceMeters()) {
            // $data['price'] = \floatval(request()->get('price')) * \floatval(request()->get('estate')['area']);
            $data['price'] = \floatval($this->price) * \floatval($this->area);
            $data['price_of_meters'] = \floatval($this->price);
        } else
            $data['price'] = $this->price;
        if ($this->userPrice) {
            $data['user_price'] = $this->userPrice;
        }

        $data['ad_type_id']  = $this->addAdType();
        return $data;
    }
    public function uniqueKeys(): array
    {
        return [
            'user_id' => $this->owner->id,
            'estate_id' => $this->estateID,
        ];
    }
    public function addAdType()
    {
        if ($this->type === 'sell' && is_null($this->adTypeID))
            return 1; //sell type

        if ($this->type == 'rent' && is_null($this->adTypeID))
            return 4; //rent type

        return $this->adTypeID;
    }
    public function getOwner(): User
    {
        return $this->owner;
    }
    public function setCategoryID(int $categoryID): self
    {
        $this->categoryID = $categoryID;

        return $this;
    }

    public function setArea(?float $area): self
    {
        $this->area = $area;
        return $this;
    }
    public function setUserPrice(?string $userPrice): self
    {
        $this->userPrice = $userPrice;
        return $this;
    }
    public function setAdTypeID(int $adTypeID): self
    {
        $this->adTypeID = $adTypeID;
        return $this;
    }
    private function isPriceMeters(): bool
    {
        return DB::table('categories')
            ->where('id', $this->categoryID)
            ->where('is_price_per_meter', true)
            ->exists();
    }
}
