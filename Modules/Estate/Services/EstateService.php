<?php

namespace Modules\Estate\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Estate\DataTransferObject\EstatableDto;
use Modules\Estate\DataTransferObject\EstateDto;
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
    private array $estateData;
    public function __construct()
    {
    }

    public function createOrUpdate(EstatableDto|Estate $estatableDto, EstateDto $estateDto)
    {
        $estateDetailsService   = new EstateDetailService($estateDto->estate['category'], $estateDto->details);
        $media                  = $estateDto->media;
        $this->addAdditionalData($estateDto->estate);
        $this->estateData['is_building'] = $estateDetailsService->isBuilding;
        $estate = null;
        if ($estatableDto instanceof EstatableDto) {
            $this->addEstatableData($estatableDto);
        } else {
            $estate = $estatableDto;
        }
        DB::transaction(function () use ($estateDetailsService, $media, $estate) {
            if (\is_null($estate))
                $estate = Estate::create($this->estateData);
            else
                $estate->update($this->estateData);
            $estate->details()->upsert(
                $estateDetailsService->create($this->estateData['category'], $estate->id),
                ['estate_id', 'estate_attribute_id']
            );
            $this->moveMedia($estate, $media);
        });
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

    public function addEstatableData(EstatableDto $estatableDto)
    {
        $this->estateData = [
            ...$this->estateData,
            ...$estatableDto->toArray(),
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
    public function prepare()
    {
    }
}