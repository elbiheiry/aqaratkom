<?php

namespace Modules\Estate\DataTransferObject;

class EstateDto
{
    public function __construct(
        public array $estate,
        public array $details,
        public array $media
    ) {
    }
}