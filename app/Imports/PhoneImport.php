<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToArray;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Validators\Failure;

class PhoneImport implements SkipsEmptyRows, ToCollection, WithValidation
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection)
    {
        return $collection;
    }

    public function rules(): array
    {
        return [
            '0' => ['required', 'regex:' . config('regex_validation.phone')],
        ];
    }

    /**
     * @return array
     */
    public function customValidationAttributes()
    {
        return ['0' => 'رقم الهاتف'];
    }

    /**
     * @param Failure ...$failures
     * @throws ValidationException
     */
    public function onFailure(Failure ...$failures)
    {
        $exception = Validator::make($failures[0]->values(), $this->rules(), $this->customValidationAttributes())->validate();

        throw $exception;
    }

    public function prepareForValidation($data, $index)
    {
        $data[0] = '+966' . $data[0];

        return $data;
    }
}
