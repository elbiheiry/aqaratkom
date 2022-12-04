<nav class="side-nav">
    <a href="" class="intro-x flex items-center pl-5 pt-4">
        <img alt="Logo" class="w-6" src="dist/images/logo.svg">
        <span class="hidden xl:block text-white text-lg ml-3"> Rubick </span>
    </a>
    <div class="side-nav__devider my-6"></div>
    <ul>
        <li>
            <a href="{{route('dashboard')}}" @class([
                'side-menu',
                'side-menu--active' => request()->routeIs('dashboard'),
            ])>
                <div class="side-menu__icon"> <i data-feather="home"></i> </div>
                <div class="side-menu__title">
                    Dashboard
                </div>
            </a>
        </li>
        <li>
            <a href="javascript:;" @class([
                'side-menu',
                'side-menu--active' => request()->routeIs('admin.index') || request()->routeIs('user.index'),
                ' side-menu--open' => request()->routeIs('admin.index') || request()->routeIs('user.index')
            ])>
                <div class="side-menu__icon">
                    <i data-feather="users"></i>
                </div>
                <div class="side-menu__title">
                    Users
                    <div class="side-menu__sub-icon ">
                        <i data-feather="chevron-down"></i>
                    </div>
                </div>
            </a>
            <ul @class([
                'side-menu__sub-open' => request()->routeIs('admin.*') || request()->routeIs('user.*')
            ])>
                <li>
                    <a href="{{route('admin.index')}}" @class([
                        'side-menu',
                        'side-menu--active' => request()->routeIs('admin.*'),
                    ])>
                        <div class="side-menu__icon"> <i data-feather="user"></i> </div>
                        <div class="side-menu__title"> Admins </div>
                    </a>
                </li>
                <li>
                    <a href="side-menu-light-dashboard-overview-2.html"  @class([
                        'side-menu',
                        'side-menu--active' => request()->routeIs('user.index'),
                    ])>
                        <div class="side-menu__icon"> <i data-feather="user"></i> </div>
                        <div class="side-menu__title"> Customers </div>
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</nav>
