<?php

namespace Modules\Auth\DataTransferObjects;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Auth\Entities\User;
use Modules\Auth\Http\Requests\Front\UpdateCompanyBranchRequest;

class UpdateCompanyBranchFrontDTO
{

    public function __construct(
        public string $name,
        public string $phone,
        public User $branch,
        public ?string $password = null,

    ) {
    }
    public static function fromRequest(UpdateCompanyBranchRequest $request, User $branch)
    {
        return new self(
            name: $request->get('name'),
            phone: $request->get('phone'),
            branch: $branch,
            password: $request->get('password'),
        );
    }
    public function toArray(): array
    {
        $data = [
            'name' => $this->name,
            'phone' => $this->phone,
        ];
        if (!is_null($this->password))
            $data['password'] = bcrypt($this->password);
        return $data;
    }
}
