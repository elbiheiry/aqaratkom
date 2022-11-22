<?php

namespace Modules\Estate\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Category\Entities\Category;
use Modules\Estate\DataTransferObject\EstatableDto;
use Modules\Estate\DataTransferObject\EstateDetailsDto;
use Modules\Estate\DataTransferObject\EstateDto;
use Modules\Estate\Entities\Estate;
use Modules\Estate\Entities\EstateMedia;
use Modules\Media\Entities\Media;
use Modules\Media\Services\LocalMediaService;
use Modules\Media\Services\RemoteMediaService;

class EstateService
{
    /**
     * flow of creating estate
     * 1)check category is building to validate the attributes of category
     * 2)validate attributes
     * 3)insert details
     * 4)move media
     */
    private array $estateData;
    public function __construct()
    {
    }

    public function createOrUpdate(EstateDto $estateDto, Estate $estate = null): Estate
    {
        $estateDetailsService   = new EstateDetailService($estateDto->getEstateDetails());
        $validatorService = new EstateValidatorService($estateDto->getEstateDetails());
        $validatorService->validate();
        $isBuilding = $this->isCategoryBuilding($estateDto->getCategory());
        if ($isBuilding)
            $validatorService->validateCategoryAttributes($estateDto->toArray());
        $this->addAdditionalData($estateDto->estate);
        $this->estateData['is_building'] = $isBuilding;
        DB::transaction(function () use ($estateDetailsService, $estateDto, &$estate) {
            if (\is_null($estate)) {
                $estate = Estate::create($this->estateData);
            } else
                $estate->update($this->estateData);
            if (count($estateDto->media))
                $this->moveMedia($estate, $estateDto->media);
            if (count($estateDto->deletedMedia))
                $this->deleteMedia($estateDto->deletedMedia);
            $estate->details()->upsert(
                $estateDetailsService->create($estate->id),
                ['estate_id', 'estate_attribute_id']
            );
        });
        return $estate;
    }
    public function addAdditionalData(array $estateData)
    {
        $this->estateData = [
            ...$estateData,
            'city_id' => $estateData['city'],
            'category_id' => $estateData['category'],
            'neighborhood_id' => isset($estateData['neighborhood']) ? $estateData['neighborhood'] : null,
        ];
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
    public function deleteMedia(array $media)
    {
        $localMediaService = new LocalMediaService();
        $remoteMediaService = new RemoteMediaService();
        $estateMedia = EstateMedia::select(['id', 'url', 'storage_location'])
            ->whereIn('uuid', $media)
            ->get()
            ->each(function (EstateMedia $media) use ($localMediaService, $remoteMediaService) {
                if ($media->storage_location == 'local')
                    $localMediaService->delete($media->url);
                else
                    $remoteMediaService->delete($media->url);
            });
        EstateMedia::whereIn('uuid', $media)->delete();
    }
    public function isCategoryBuilding(int $categoryID)
    {
        return Category::select(['is_building'])->find($categoryID)->is_building;
    }
}