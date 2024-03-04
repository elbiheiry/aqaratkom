<?php

namespace Modules\Auth\DataTransferObjects;

use Modules\Setting\Services\SettingsService;
use Illuminate\Support\Str;
use Modules\Auth\Http\Requests\StoreCompanyBranchRequest;

class CreateCompanyBranchDTO
{

    public function __construct(
        public string $name,
        public string $phone,
        public string $email,
        public string $password,
        public int $companyID,
        public string $nationalityID,
    ) {
    }
    public static function fromRequest(StoreCompanyBranchRequest $request, MainAccountCompanyDTO $companyDTO)
    {
        return new self(
            name: $request->get('name'),
            phone: $request->get('phone'),
            email: $companyDTO->email,
            password: $request->get('password'),
            companyID: $companyDTO->id,
            nationalityID: $companyDTO->nationalityID,
        );
    }
    public function toArray(): array
    {
        $uuid = Str::uuid()->toString();
        $separatedUUID = explode('-', $uuid);
        $this->email = str_replace('@', '@' . $separatedUUID[count($separatedUUID) - 1], $this->email);
        return [
            'free_ads' => SettingsService::getSingle('free_package', 'ads-company-count')['value'],
            'nationality_id' => $this->nationalityID,
            'is_authorized' => true,
            'uuid' => $uuid,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'password' => bcrypt($this->password),
            'main_account_id' => $this->companyID,
            'type' => 'company_branch'
        ];
    }
}
