<?php

namespace Modules\Auth\Services;

use Modules\Auth\DataTransferObjects\CreateCompanyDTO;
use Modules\Auth\DataTransferObjects\CreateMarketerDTO;
use Modules\Auth\Entities\User;

class UpgradeAccountService
{
    public function upgradeToOwner(User $user)
    {
        $user->assignRole('owner');
        $user->removeRole('customer');
    }
    public function upgradeToMarketer(CreateMarketerDTO $dto)
    {
        $dto->user->marketerProfile()->create($dto->toArray());
        $dto->user->syncRoles('marketer');
    }
    public function upgradeToCompany(CreateCompanyDTO $dto)
    {
        $dto->user->companyProfile()->create($dto->toArray());
        $dto->user->syncRoles('company');
    }
}