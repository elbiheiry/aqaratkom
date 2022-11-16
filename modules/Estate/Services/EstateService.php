<?php

namespace Modules\Estate\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Category\Entities\Category;
use Modules\Estate\DataTransferObject\EstatableDto;
use Modules\Estate\DataTransferObject\EstateDetailsDto;
use Modules\Estate\Entities\Estate;
use Modules\Media\Entities\Media;

class EstateService
{
    /**
     * flow of creating estate
     * 1)check category is building to validate the attributes of category
     * 2)validate attributes
     * 3)insert details
     * 4)move media
     */
    public function __construct()
    {
    }
    public function create(EstatableDto $estatableDto, Request $request)
    {
        $estateData = $request->get('estate');
        $category = $request->get('estate')['category'];
        $estateDetails = $request->get('details');
        $media = $request->get('media');
        $validatorService = new EstateValidatorService($estateDetails, $category);
        $isBuilding = $this->isCategoryBuilding($category);
        if ($isBuilding)
            $validatorService->validateCategoryAttributes($request->all());
        $validatorService->validate();
        $estateDetailDto = new EstateDetailsDto(null, $estateDetails, $validatorService->getAttributes());
        DB::transaction(function () use ($estateData, $isBuilding, $estatableDto, $estateDetailDto, $media) {
            $estateData = [
                ...$estateData,
                'city_id' => $estateData['city'],
                'category_id' => $estateData['category'],
                'neighborhood_id' => isset($estateData['neighborhood']) ? $estateData['neighborhood'] : null,
                'is_building' => $isBuilding,
                ...$estatableDto->toArray(),
            ];
            $estate = Estate::create($estateData);
            $estateDetailDto->estateID = $estate->id;
            $formattedDetails = $this->format($estateDetailDto);
            $estate->details()->insert($formattedDetails);
            $this->moveMedia($estate, $media);
        });
    }

    public function format(EstateDetailsDto $estateDetailDto)
    {
        $formattedDetails = [];
        foreach ($estateDetailDto->estateDetails as $value) {
            $type = $estateDetailDto->estateAttributes[$value['attribute']]->type;
            $isUserDefinedAttribute = $type == 'number' || $type == 'string';
            $attributeValue = $isUserDefinedAttribute ? [
                'value' => $value['value'],
                'type' => $type,
            ] : [];
            $formattedDetails[] = [
                'estate_id' => $estateDetailDto->estateID,
                'estate_attribute_id' => $value['attribute'],
                'type' => !$isUserDefinedAttribute ? "select" : "user_value",
                'estate_attribute_value_id' => $isUserDefinedAttribute ? null : $value['value'],
                'value' => \json_encode($attributeValue),
            ];
        }
        return $formattedDetails;
    }
    public function isCategoryBuilding(int $categoryID)
    {
        return Category::select(['is_building'])->find($categoryID)->is_building;
    }
    public function moveMedia(Estate $estate, array $media)
    {
        $formattedMedia = Media::select(['uuid', 'url', 'type', 'storage_location'])
            ->whereIn('uuid', $media)
            ->get()
            ->map(function ($m) use ($estate) {
                $m->estate_id = $estate->id;
                return $m;
            })->toArray();
        $estate->media()->insert($formattedMedia);
        Media::whereIn('uuid', $media)->delete();
    }
}