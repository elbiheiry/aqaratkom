<?php

namespace Modules\Estate\DataTransferObject;

class EstateDto
{
    private EstateDetailsDto $estateDetailsDto;
    public function __construct(
        public array $estate,
        public array $details = [],
        public array $media,
        public array $deletedMedia = [],
    ) {
        $this->estateDetailsDto = new EstateDetailsDto($this->getCategory(), $this->details);
    }
    public function toArray()
    {
        return  [
            'estate' => $this->estate,
            'details' => $this->details,
            'media' => $this->media,
        ];
    }
    public function getCategory(): int
    {
        return $this->estate['category'];
    }
    public function getEstateDetails(): EstateDetailsDto
    {
        return $this->estateDetailsDto;
    }
}