<?php

namespace Modules\Users\Http\Controllers;

use App\DataTransferObjects\CoordinateDto;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auth\Entities\User;
use Modules\City\Entities\City;

class ChangeUsersTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function showMarketerForm(User $user)
    {
        return view('users::marketers.form', \compact('user'));
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function showCompanyForm(User $user)
    {
        $coordinate = new CoordinateDto(
            lat: $user->companyProfile->lat ?? 21.492500,
            long: $user->companyProfile->long ?? 39.177570
        );
        $cities = City::select(['id', 'name'])->get();
        return view('users::companies.form', \compact('user', 'coordinate', 'cities'));
    }

    public function showOwnerForm(User $user)
    {
        return view("users::owners.form", compact('user'));
    }
}
