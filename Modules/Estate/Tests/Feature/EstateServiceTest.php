<?php

use Modules\Estate\DataTransferObject\EstateDetailsDto;
use Modules\Estate\Services\EstateValidatorService;

uses(Tests\TestCase::class);

test('test_estate_service_will_not_return_error', function () {
    $json = '[
        {
            "attribute":1,
            "value":2
        },
        {
            "attribute":2,
            "value":2
        },
        {
            "attribute":3,
            "value":1
        },
        {
            "attribute":4,
            "value":4
        }

    ]';

    $dto = new EstateDetailsDto(json_decode($json, true));
    $service = new  EstateValidatorService($dto, 1);
    $service->validateMissingAttributes();
});