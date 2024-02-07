<?php

namespace Modules\Auth\DataTransferObjects;


class MainAccountCompanyDTO
{

    public function __construct(
        public string $email,
        public int $id,
        public string $nationalityID
    ) {
    }
}