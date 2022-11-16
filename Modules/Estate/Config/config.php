<?php

return [
    'name' => 'Estate',
    'validation_rules' => [
        'estate'                    => 'required|array',
        'estate.city'               => 'required|numeric|exists:cities,id',
        'estate.category'           => 'required|numeric|exists:categories,id',
        'estate.neighborhood'       => 'nullable|numeric|exists:neighborhoods,id',
        'estate.title'              => 'required|string|min:3|max:120',
        'estate.description'        => 'required|string|min:3|max:2000',
        'estate.area'               => 'required|numeric|min:1',
        'estate.lat'                => 'required|numeric|min:-180|max:180',
        'estate.long'               => 'required|numeric|min:-180|max:180',
        'media'                     => 'required|array|min:2',
        'media.*'                   => 'required|string|uuid|exists:media,uuid',
        'details'                   => 'required|array',
        'details.*.attribute'       => 'required|numeric|min:1',
        'details.*.value'           => 'required',
    ],
    'category_is_building_validation_rules' => [
        'estate.age'                => 'required|numeric|min:0|max:100',
        'estate.is_furniture'       => 'required|boolean',
        'estate.bed_room'           => 'required|numeric|min:1|max:50',
    ]
];