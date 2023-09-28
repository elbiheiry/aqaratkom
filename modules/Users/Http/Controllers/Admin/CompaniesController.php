<?php

namespace Modules\Users\Http\Controllers\Admin;

use App\DataTransferObjects\CoordinateDto;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auth\Entities\User;
use Modules\City\Entities\City;
use Modules\Users\Http\Requests\UpdateCompanyRequest;
use Modules\Users\Services\UsersService;

class CompaniesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $usersService = new UsersService();
        $companies = $usersService->getCompanies();
        return view('users::companies.index', compact('companies'));
    }
    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit(User $user)
    {
        $coordinate = new CoordinateDto(
            lat: $user->companyProfile->lat,
            long: $user->companyProfile->long,
        );
        $cities = City::select(['id', 'name'])->get();
        return view('users::companies.edit', compact('user', 'coordinate', 'cities'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdateCompanyRequest $request, User $user)
    {
        $user->update($request->validated());
        if ($request->has('image'))
            $request->merge([
                'logo'
                => \update_image([
                    'oldLink'   => $user->companyProfile->logo,
                    'icon'      => $request->file('image'),
                    'disk'      => 'companies',
                ]),
            ]);
        $user->companyProfile()->update($request->only(['whatsapp_number', 'city_id', 'description', 'lat', 'long', 'commercial_register_number', 'logo']));
        return success_update('company.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(User $user)
    {
        $user->delete();
        return \success_delete('company.index');
    }

    /**
     * switch user to is featured only for companies and marketers
     *
     * @param User $user
     * @return void
     */
    public function setIsFeatured(User $user)
    {
        abort_if(!auth()->user()->hasRole('admin') , 404);

        if ($user->is_featured == 0) {
            $user->update([
                'is_featured' => 1
            ]);
        }else{
            $user->update([
                'is_featured' => 0
            ]);
        }

        return success_update('company.index');
    }
}