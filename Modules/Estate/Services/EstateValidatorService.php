<?php

namespace Modules\Estate\Services;

use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EstateValidatorService
{
    protected array $validationMessages = [];
    public function __construct(protected array $data, protected int $categoryID)
    {
        $this->data = Arr::keyBy($this->data, 'attribute');
    }
    public function validate()
    {
        $this->validateAttributes();
    }
    public function validateAttributes()
    {
        $attributesIDs = \array_keys($this->data);

        $attributes = DB::table('estate_attributes')
            ->select(['id', 'type', 'name'])
            ->where('category_id', $this->categoryID)
            ->get()
            ->keyBy('id')
            ->toArray();
        $this->validateMissingAttributes($attributesIDs, $attributes);
        $selectAttributes = array_filter($attributes, fn ($attribute) => $attribute->type == 'select' || $attribute->type == 'radio');
        $this->validateSelectAttributeValues($selectAttributes);
        $inputAttributes = \array_diff_key($attributes, $selectAttributes);
        $this->validateInputAttributeValues($inputAttributes);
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
        $this->throwException($diffAttributes);
    }
    public function throwException($invalidArray)
    {
        if (count($invalidArray))
            throw  ValidationException::withMessages($this->formatMessages($invalidArray));
    }
    public function validateSelectAttributeValues(array $attributes)
    {
        $attributesIDs = array_keys($attributes);
        $values = DB::table('estate_attribute_values')
            ->select(['id', 'estate_attribute_id'])
            ->whereIn('estate_attribute_id', $attributesIDs)
            ->get()
            ->groupBy('estate_attribute_id')
            ->map(function ($value) {
                return $value->keyBy('id');
            })
            ->toArray();
        $invalidValues = [];
        foreach ($values as $key => $value) {
            $attribute = $attributes[$key];
            if (!isset($value[$this->data[$key]['value']])) {
                $invalidValues[] = $attribute;
            }
        }
        $this->throwException($invalidValues);
    }
    public function validateInputAttributeValues(array $attributes)
    {
        $numberAttributes = array_filter($attributes, fn ($attribute) => $attribute->type == 'number');
        $this->validateInputAttributes('required|numeric|min:1|max:100', $numberAttributes);
        $stringAttributes = array_filter($attributes, fn ($attribute) => $attribute->type == 'string');
        $this->validateInputAttributes('required|string|min:3|max:120', $stringAttributes);
    }
    public function validateInputAttributes(string $rule, array $attributes)
    {
        $attributeNames = array_column($attributes, 'name');
        $rules = \array_fill_keys($attributeNames, $rule);
        $validatingData = [];
        foreach ($attributes as $key => $value) {
            $validatingData[$value->name] = $this->data[$key]['value'];
        }
        validator()->make($validatingData, $rules)->validate();
    }
}