<?php

namespace Modules\Ad\DataTransferObject;

class AdDto
{
    private int $estateID;
    public function __construct(
        private string $type,
        private string $price,
        private int $ownerID,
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
            'user_id' => $this->ownerID,
            'type' => $this->type,
            'estate_id' => $this->estateID,
            'price' => $this->price,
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