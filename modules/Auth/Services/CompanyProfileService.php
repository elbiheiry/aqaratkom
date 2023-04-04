<?php

namespace Modules\Auth\Services;

use Illuminate\Support\Facades\DB;
use Modules\Auth\Entities\User;
use Modules\Auth\Http\Requests\Api\RegisterRequest;
use Illuminate\Support\Str;
use Modules\Auth\Entities\CompanyProfile;
use Modules\Auth\Http\Requests\Api\CompanyRequest;
use Modules\Auth\Http\Requests\Api\UpdateCompanyRequest;

class CompanyProfileService
{
    public static function create(CompanyRequest $request, User $user)
    {
        DB::transaction(function () use ($request, $user) {
            $user->update(['type' => 'company']);
            $uuid
                = Str::uuid();
            $request->merge([
                'logo' => $request->file('logo')->store('', ['disk' => 'companies']),
                'uuid' => $uuid,
                'whatsapp_number' => $user->phone,
                'qr_code' => create_qr_code($uuid)
            ]);

            $user->companyProfile()->create($request->all());
            $user->removeRole('customer');
            $user->assignRole('company');
        });
    }
    public static function update(UpdateCompanyRequest $request, CompanyProfile $profile)
    {
        DB::transaction(function () use ($request, $profile) {
            if ($request->hasFile('logo')) {
                $request->merge([
                    'logo' => $request->file('logo')->store('', ['disk' => 'companies']),
                ]);
            }
            $profile->update($request->all());
        });
    }
}