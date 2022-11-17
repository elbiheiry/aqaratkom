<?php

namespace Modules\Estate\Services;

use Modules\Category\Entities\Category;
use Modules\Estate\DataTransferObject\EstateDetailsDto;

class EstateDetailService
{
    private EstateDetailsDto $estateDetailsDto;
    public bool $isBuilding;
    public function __construct(private int $categoryID, array $estateDetails)
    {
        $this->estateDetailsDto  = new EstateDetailsDto($estateDetails);
        $this->isBuilding = $this->isCategoryBuilding();
    }
    public function create(int $estateID)
    {
        $validatorService = new EstateValidatorService($this->estateDetailsDto, $this->categoryID);

        if ($this->isBuilding)
            $validatorService->validateCategoryAttributes(request()->all());
        $validatorService->validate();
        $this->estateDetailsDto->setRetrievedAttributes($validatorService->getAttributes());
        return $this->estateDetailsDto->format($estateID);
    }
    public function isCategoryBuilding()
    {
        return Category::select(['is_building'])->find($this->categoryID)->is_building;
    }
}