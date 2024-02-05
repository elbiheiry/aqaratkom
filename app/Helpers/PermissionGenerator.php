<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;

class PermissionGenerator
{
    public static function generate()
    {
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $collection = Route::getRoutes();

        $permissions = [];
        $modules = [];

        foreach ($collection as $route) {
            $routeName = $route->getName();
            $routePartials = explode('.', $routeName);
            if ($routeName && $routePartials[0] == 'dashboard' && !in_array($routeName, config('permission_routes.excluded_routes'))) {
                // dump($routeName);
                dump($routePartials);
                if (count($routePartials) < 3)
                    dd('');
                $page = $routePartials[1];
                $action = $routePartials[2];
                $modules[] = $page;
                switch (true) {
                    case in_array($action, ['index', 'show']):
                        $permissions['view_' . $page] = [
                            'name' => 'view_' . $page,
                            'guard_name' => 'web',
                        ];
                        break;

                    case in_array($action, ['create', 'store']):
                        $permissions['create_' . $page] =
                            [
                                'name' => 'create_' . $page,
                                'guard_name' => 'web',
                            ];
                        break;

                    case in_array($action, ['edit', 'update']):
                        $permissions['edit_' . $page] =
                            [
                                'name' => 'edit_' . $page,
                                'guard_name' => 'web',
                            ];;
                        break;

                    case in_array($action, ['destroy']):
                        $permissions['delete_' . $page] =
                            [
                                'name' => 'delete_' . $page,
                                'guard_name' => 'web',
                            ];
                        break;

                    default:
                        $permissions[$action . '_' . $page] =
                            [
                                'name' => $action . '_' . $page,
                                'guard_name' => 'web',
                            ];
                        break;
                }
            }
        }
        // Permission::insert($permissions);
        dd($permissions);
        // foreach ($permissions as $key => $permission) {
        //     Permission::findOrCreate($key);
        // }
    }
}
