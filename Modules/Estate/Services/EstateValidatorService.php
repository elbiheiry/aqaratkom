<?php

namespace Modules\Estate\Services;

use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EstateValidatorService
{
    protected array $validationMessages = [];
    public function __construct(protected array $data, protected int $categoryID)
    {
    }
    public function validate()
    {
    }
    public function validateAttributes()
    {
        $attributesIDs = array_column($this->data, 'attribute');
        $attributes = DB::table('estate_attributes')
            ->select(['id', 'type', 'name'])
            ->where('category_id', $this->categoryID)
            ->whereIn('id', $attributesIDs)
            ->get()
            ->keyBy('id')
            ->toArray();
        $this->validateMissingAttributes($attributesIDs, $attributes);
        $attributesIDs = array_column($this->data, 'attribute');
        //get the attributes of select type
        //ge the attributes of type input
    }
    public function formatMessages(array $keys)
    {
        $validationMessages = [];
        foreach ($keys as $key => $value) {
            $validationMessages[] = __('validation.required', ['attribute' => $value->name]);
        }
        return $validationMessages;
    }
    public function validateMissingAttributes(array $ids, array $attributes)
    {
        $diffAttributes = \array_diff_key($attributes, \array_flip($ids));
        if (count($diffAttributes))
            throw  ValidationException::withMessages($this->formatMessages($diffAttributes));
    }
    public function validateAttributeValues(array $valuesIDs, array $attributesIDs)
    {
        $values = DB::table('estate_attribute_values')
            ->select(['id', 'estate_attribute_id'])
            ->whereIn('estate_attribute_id', $attributesIDs)
            ->whereIn('id', $valuesIDs)
            ->get()
            ->keyBy('estate_attribute_id')
            ->toArray();
    }
}