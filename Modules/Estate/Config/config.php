<?php

use Illuminate\Validation\Rule;
use Modules\Estate\Entities\EstateAttribute;

return [
    'name' => 'Estate',
    'validation_rules' => [
        'estate'                    => 'required|array',
        'estate.city'               => 'required|numeric|exists:cities,id',
        'estate.category'           => 'required|numeric|exists:categories,id',
        'estate.neighborhood'       => 'nullable|numeric|exists:neighborhoods,id',
        'estate.title'              => 'required|string|min:3|max:120',
        'estate.address'            => 'required|string|min:3|max:120',
        'estate.description'        => 'required|string|min:3|max:2000',
        'estate.area'               => 'required|numeric|min:1',
        'estate.lat'                => 'required|numeric|min:-180|max:180',
        'estate.long'               => 'required|numeric|min:-180|max:180',

        'details'                   => [

            Rule::requiredIf(function () {
                $status = EstateAttribute::where('category_id', request()->get('estate')['category'])->count() != 0;
                return $status;
            }), 'array',
        ],
        'details.*.attribute'       => 'required|numeric|min:1',
        'details.*.value'           => 'required',
    ],
    'media_validation_rule' => [
        'media'                     => 'required|array|min:2|max:10',
        'media.*'                   => 'required|string|uuid|exists:media,uuid',
    ],
    'update_media_validation_rule' => [
        'new_media'                 => 'sometimes|array',
        'new_media.*'               => 'required|string|uuid|exists:media,uuid',
        'deleted_media'             => 'sometimes|array',
        'deleted_media.*'           => 'required|string|uuid|exists:estate_media,uuid',
    ],
    'category_is_building_validation_rules' => [
        'estate.age'                => 'required|numeric|min:0|max:100',
        'estate.is_furniture'       => 'required|boolean',
        'estate.bedroom'           => 'required|numeric|min:1|max:50',
    ]
];