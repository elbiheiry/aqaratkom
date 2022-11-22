<?php

namespace Modules\Estate\Services;

use Modules\Category\Entities\Category;
use Modules\Estate\DataTransferObject\EstateDetailsDto;

class EstateDetailService
{

    public function __construct(protected EstateDetailsDto $estateDetailsDto)
    {
    }
    public function create(int $estateID): array
    {
        return $this->estateDetailsDto
            ->format($estateID);
    }
}