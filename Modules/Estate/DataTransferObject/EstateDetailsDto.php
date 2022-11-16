<?php

namespace Modules\Estate\DataTransferObject;

class EstateDetailsDto
{
    public function __construct(
        public ?int $estateID = null,
        public array $estateDetails,
        public array $estateAttributes,
    ) {
    }
}