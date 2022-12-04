<?php

namespace App\Services;

use App\Models\BreadCrumb;
use App\Models\BreadCrump;

class BreadCrumbGenerator
{
    public static function generate()
    {
        $routeName = request()->route()->getName();
        $routeNameArray = explode('.', $routeName);
        $action = array_pop($routeNameArray);
        $breadCrumbs = [];
        foreach ($routeNameArray as $breadcrumb) {
            $breadCrumbs[] = new BreadCrumb(name: __('sidebar')[$breadcrumb], route: static::$routes[$breadcrumb]);
        }
        if ($action == 'create')
            $breadCrumbs[] = new BreadCrumb(name: __('admin.add', ['attribute' => '']));

        if ($action == 'edit')
            $breadCrumbs[] = new BreadCrumb(name: __('admin.update', ['attribute' => '']));
        return $breadCrumbs;
    }
    private static array $routes = [
        'dashboard' => 'dashboard',
        'admin' => 'dashboard.admin.index',
        'role' => 'dashboard.role.index',
    ];
}