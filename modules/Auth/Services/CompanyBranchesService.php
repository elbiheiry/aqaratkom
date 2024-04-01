<?php

namespace Modules\Auth\Services;

use App\Exceptions\ExceededCompanyBranchesCountException;
use Modules\Auth\DataTransferObjects\CreateCompanyBranchDTO;
use Modules\Auth\DataTransferObjects\UpdateCompanyBranchDTO;
use Modules\Auth\DataTransferObjects\UpdateCompanyBranchFrontDTO;
use Modules\Auth\Entities\CompanyBranch;
use Modules\Auth\Entities\User;
use Modules\Package\Enums\PackageFeatureTypeEnum;
use Modules\Subscription\Services\Features\IncrementFeatureUsageHandler;
use Modules\Subscription\Services\SubscriptionService;

class CompanyBranchesService
{
    public function __construct()
    {
        //
    }
    public function getCompanyBranches(int $companyId)
    {
        return User::query()->select(['id', 'name', 'phone', 'uuid'])->where('main_account_id', $companyId)->get();
    }

    public function create(CreateCompanyBranchDTO $dto)
    {
        $activeSubscription = SubscriptionService::getActiveSubscription($dto->companyID);
        $feature = $activeSubscription->getFeature(PackageFeatureTypeEnum::CompanyBranches);
        $handler = new IncrementFeatureUsageHandler();

        // if ($this->checkBranchesCount($dto->companyID)) {
        $branch = User::query()->create($dto->toArray());
        try {
            $handler->handle($feature, $branch);
        } catch (\Throwable $th) {
            $branch->delete();
            //throw $th;
        }

        // }
    }
    public function update(UpdateCompanyBranchDTO $dto)
    {
        $dto->branch->update($dto->toArray());
    }

    public function updateFront(UpdateCompanyBranchFrontDTO $dto)
    {
        $dto->branch->update($dto->toArray());
    }
    /**
     * @param int $companyID
     * @return bool
     * @throws ExceededCompanyBranchesCountException
     */
    public function checkBranchesCount(int $companyID)
    {
        if (User::query()->where('main_account_id', $companyID)->count() == 10) {
            throw new ExceededCompanyBranchesCountException();
        }
        return true;
    }
}
