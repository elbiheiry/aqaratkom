<nav class="side-nav">
    <a href="" class="intro-x flex items-center pl-5 pt-4">
        <img alt="Logo" class="w-100" src="{{ asset('default/logo.png') }}">
    </a>
    <div class="side-nav__devider my-6"></div>
    <ul>
        <li>
            <a href="{{ route('dashboard') }}" @class([
                'side-menu',
                'side-menu--active' => request()->routeIs('dashboard'),
            ])>
                <div class="side-menu__icon"><i data-feather="home"></i></div>
                <div class="side-menu__title">
                    {{ __('sidebar.dashboard') }}
                </div>
            </a>
        </li>
        @if (has_permissions('view_owner', 'view_customer', 'view_marketer', 'view_company'))
            <li>
                <a href="javascript:;" @class([
                    'side-menu',
                    'side-menu--active' =>
                        request()->routeIs('dashboard.owner.*') ||
                        request()->routeIs('dashboard.customer.*') ||
                        request()->routeIs('dashboard.marketer.*') ||
                        request()->routeIs('dashboard.company.*'),
                    ' side-menu--open' =>
                        request()->routeIs('dashboard.owner.*') ||
                        request()->routeIs('dashboard.customer.*') ||
                        request()->routeIs('dashboard.marketer.*') ||
                        request()->routeIs('dashboard.company.*'),
                ])>
                    <div class="side-menu__icon">
                        <i data-feather="users"></i>
                    </div>
                    <div class="side-menu__title">
                        {{ __('sidebar.users') }}
                        <div class="side-menu__sub-icon ">
                            <i data-feather="chevron-down"></i>
                        </div>
                    </div>
                </a>
                <ul @class([
                    'side-menu__sub-open' =>
                        request()->routeIs('dashboard.owner.*') ||
                        request()->routeIs('dashboard.customer.*') ||
                        request()->routeIs('dashboard.marketer.*') ||
                        request()->routeIs('dashboard.company.*'),
                ])>
                    @can('view_customer')
                        <li>
                            <a href="{{ route('dashboard.customer.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.customer.index'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="user"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.customers') }} </div>
                            </a>
                        </li>
                    @endcan
                    @can('view_owner')
                        <li>
                            <a href="{{ route('dashboard.owner.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.owner.index'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="user"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.owners') }} </div>
                            </a>
                        </li>
                    @endcan
                    @can('view_marketer')
                        <li>
                            <a href="{{ route('dashboard.marketer.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.marketer.index'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="user"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.marketers') }} </div>
                            </a>
                        </li>
                    @endcan
                    @can('view_company')
                        <li>
                            <a href="{{ route('dashboard.company.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.company.index'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="user"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.companies') }} </div>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endif
        @if (has_permissions('view_admin', 'view_role', 'view_customers-otps'))
            <li>
                <a href="javascript:;" @class([
                    'side-menu',
                    'side-menu--active' =>
                        request()->routeIs('dashboard.admin.*') ||
                        request()->routeIs('dashboard.customers-otps.*') ||
                        request()->routeIs('dashboard.role.*'),
                    ' side-menu--open' =>
                        request()->routeIs('dashboard.admin.*') ||
                        request()->routeIs('dashboard.customers-otps.*') ||
                        request()->routeIs('dashboard.role.*'),
                ])>
                    <div class="side-menu__icon">
                        <i data-feather="users"></i>
                    </div>
                    <div class="side-menu__title">
                        {{ __('sidebar.admin') }}
                        <div class="side-menu__sub-icon ">
                            <i data-feather="chevron-down"></i>
                        </div>
                    </div>
                </a>
                <ul @class([
                    'side-menu__sub-open' =>
                        request()->routeIs('dashboard.admin.*') ||
                        request()->routeIs('dashboard.customers-otps.*') ||
                        request()->routeIs('dashboard.role.*'),
                ])>
                    @can('view_customers-otps')
                        <li>
                            <a href="{{ route('dashboard.customers-otps.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.customers-otps.index'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="user"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.customers-otps') }} </div>
                            </a>
                        </li>
                    @endcan
                    @can('view_admin')
                        <li>
                            <a href="{{ route('dashboard.admin.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.admin.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="user"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.admins') }} </div>
                            </a>
                        </li>
                    @endcan
                    @can('view_role')
                        <li>
                            <a href="{{ route('dashboard.role.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.role.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="lock"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.roles') }} </div>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endif
        @if (has_permissions('view_category', 'view_featured-category', 'view_city'))
            <li>
                <a href="javascript:;" @class([
                    'side-menu',
                    'side-menu--active' =>
                        request()->routeIs('dashboard.category.*') ||
                        request()->routeIs('dashboard.city.*') ||
                        request()->routeIs('dashboard.featured-category.*'),
                    ' side-menu--open' =>
                        request()->routeIs('dashboard.category.*') ||
                        request()->routeIs('dashboard.city.*') ||
                        request()->routeIs('dashboard.featured-category.*'),
                ])>
                    <div class="side-menu__icon">
                        <i data-feather="bookmark"></i>
                    </div>
                    <div class="side-menu__title">
                        {{ __('sidebar.ad_settings') }}
                        <div class="side-menu__sub-icon ">
                            <i data-feather="chevron-down"></i>
                        </div>
                    </div>
                </a>
                <ul @class([
                    'side-menu__sub-open' =>
                        request()->routeIs('dashboard.category.*') ||
                        request()->routeIs('dashboard.city.*') ||
                        request()->routeIs('dashboard.featured-category.*'),
                ])>
                    @can('view_category')
                        <li>
                            <a href="{{ route('dashboard.category.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.category.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="bookmark"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.categories') }} </div>
                            </a>
                        </li>
                    @endcan
                    @can('view_featured-category')
                        <li>
                            <a href="{{ route('dashboard.featured-category.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.featured-category.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="bookmark"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.featured_categories') }} </div>
                            </a>
                        </li>
                    @endcan
                    @can('view_city')
                        <li>
                            <a href="{{ route('dashboard.city.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.city.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="bookmark"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.cities') }} </div>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endif
        @if (has_permissions('view_ad', 'view_unlicensed-ad'))
            <li>
                <a href="javascript:;" @class([
                    'side-menu',
                    'side-menu--active' =>
                        request()->routeIs('dashboard.unlicensed-ad.index') ||
                        request()->routeIs('dashboard.ad.*'),
                    ' side-menu--open' =>
                        request()->routeIs('dashboard.unlicensed-ad.index') ||
                        request()->routeIs('dashboard.ad.*'),
                ])>
                    <div class="side-menu__icon">
                        <i data-feather="map-pin"></i>
                    </div>
                    <div class="side-menu__title">
                        {{ __('sidebar.ads') }}
                        <div class="side-menu__sub-icon ">
                            <i data-feather="chevron-down"></i>
                        </div>
                    </div>
                </a>
                <ul @class([
                    'side-menu__sub-open' =>
                        request()->routeIs('dashboard.unlicensed-ad.index') ||
                        request()->routeIs('dashboard.ad.*'),
                ])>
                    @can('view_ad')
                        <li>
                            <a href="{{ route('dashboard.ad.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.ad.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="map-pin"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.estates') }} </div>
                            </a>
                        </li>
                    @endcan
                    @can('view_unlicensed-ad')
                        <li>
                            <a href="{{ route('dashboard.unlicensed-ad.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.unlicensed-ad.index'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="map-pin"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.unlicensed-ads') }} </div>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endif

        @if (has_permissions('view_ad-license-requests-completed', 'view_ad-license-requests-pending'))
            <li>
                <a href="javascript:;" @class([
                    'side-menu',
                    'side-menu--active' =>
                        request()->routeIs('dashboard.ad-license-requests-completed.index') ||
                        request()->routeIs('dashboard.ad-license.show') ||
                        request()->routeIs('dashboard.ad-license-requests-pending.index'),
                    ' side-menu--open' =>
                        request()->routeIs('dashboard.ad-license-requests-completed.index') ||
                        request()->routeIs('dashboard.ad-license.show') ||
                        request()->routeIs('dashboard.ad-license-requests-pending.index'),
                ])>
                    <div class="side-menu__icon">
                        <i data-feather="map-pin"></i>
                    </div>
                    <div class="side-menu__title">
                        {{ __('sidebar.ad-license-requests') }}
                        <div class="side-menu__sub-icon ">
                            <i data-feather="chevron-down"></i>
                        </div>
                    </div>
                </a>
                <ul @class([
                    'side-menu__sub-open' =>
                        request()->routeIs('dashboard.ad-license-requests-completed.index') ||
                        request()->routeIs('dashboard.ad-license.show') ||
                        request()->routeIs('dashboard.ad-license-requests-pending.index'),
                ])>
                    @can('view_ad-license-requests-pending')
                        <li>
                            <a href="{{ route('dashboard.ad-license-requests-pending.index') }}"
                                @class([
                                    'side-menu',
                                    'side-menu--active' => request()->routeIs(
                                        'dashboard.ad-license-requests-pending.index'),
                                ])>
                                <div class="side-menu__icon"><i data-feather="map-pin"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.pending') }} </div>
                            </a>
                        </li>
                    @endcan
                    @can('view_ad-license-requests-completed')
                        <li>
                            <a href="{{ route('dashboard.ad-license-requests-completed.index') }}"
                                @class([
                                    'side-menu',
                                    'side-menu--active' => request()->routeIs(
                                        'dashboard.ad-license-requests-completed.*'),
                                ])>
                                <div class="side-menu__icon"><i data-feather="x-circle"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.completed') }} </div>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endif
        @if (has_permissions('view_ad-visit', 'view_ad-report', 'view_ad-filter', 'view_ad-request'))
            <li>
                <a href="javascript:;" @class([
                    'side-menu',
                    'side-menu--active' =>
                        request()->routeIs('dashboard.ad-visit.*') ||
                        request()->routeIs('dashboard.ad-report.*') ||
                        request()->routeIs('dashboard.ad-filter.*') ||
                        request()->routeIs('dashboard.ad-request.*'),
                    ' side-menu--open' =>
                        request()->routeIs('dashboard.ad-visit.*') ||
                        request()->routeIs('dashboard.ad-report.*') ||
                        request()->routeIs('dashboard.ad-filter.*') ||
                        request()->routeIs('dashboard.ad-request.*'),
                ])>
                    <div class="side-menu__icon">
                        <i data-feather="map-pin"></i>
                    </div>
                    <div class="side-menu__title">
                        {{ __('sidebar.other-ads-settings') }}
                        <div class="side-menu__sub-icon ">
                            <i data-feather="chevron-down"></i>
                        </div>
                    </div>
                </a>
                <ul @class([
                    'side-menu__sub-open' =>
                        request()->routeIs('dashboard.ad-visit.*') ||
                        request()->routeIs('dashboard.ad-report.*') ||
                        request()->routeIs('dashboard.ad-filter.*') ||
                        request()->routeIs('dashboard.ad-request.*'),
                ])>

                    @can('view_ad-visit')
                        <li>
                            <a href="{{ route('dashboard.ad-visit.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.ad-visit.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="file-text"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.visits') }} </div>
                            </a>
                        </li>
                    @endcan
                    @can('view_ad-filter')
                        <li>
                            <a href="{{ route('dashboard.ad-filter.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.ad-filter.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="file-text"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.ad-filters') }} </div>
                            </a>
                        </li>
                    @endcan

                </ul>
            </li>
        @endif
        {{-- @if (has_permissions('view_estate_request')) --}}
        <li>
            <a href="javascript:;" @class([
                'side-menu',
                'side-menu--active' => request()->routeIs('dashboard.estaterequest.index'),
                ' side-menu--open' => request()->routeIs('dashboard.estaterequest.index'),
            ])>
                <div class="side-menu__icon">
                    <i data-feather="map-pin"></i>
                </div>
                <div class="side-menu__title">
                    طلبات العقار
                    <div class="side-menu__sub-icon ">
                        <i data-feather="chevron-down"></i>
                    </div>
                </div>
            </a>
            <ul @class([
                'side-menu__sub-open' => request()->routeIs(
                    'dashboard.estaterequest.index'),
            ])>


                <li>
                    <a href="{{ route('dashboard.estaterequest.index', ['type' => 'approved']) }}"
                        @class([
                            'side-menu',
                            'side-menu--active' =>
                                request()->routeIs('dashboard.estaterequest.index') &&
                                request()->input('type') == 'approved',
                        ])>
                        <div class="side-menu__icon"><i data-feather="file-text"></i></div>
                        <div class="side-menu__title"> مكتمل </div>
                    </a>
                </li>
                <li>
                    <a href="{{ route('dashboard.estaterequest.index', ['type' => 'pending']) }}"
                        @class([
                            'side-menu',
                            'side-menu--active' =>
                                request()->routeIs('dashboard.estaterequest.index') &&
                                request()->input('type') == 'pending',
                        ])>
                        <div class="side-menu__icon"><i data-feather="file-text"></i></div>
                        <div class="side-menu__title"> قيد المعالجة </div>
                    </a>
                </li>

            </ul>
        </li>
        {{-- @endif --}}
        @can('view_mortgage')
            <li>
                <a href="{{ route('dashboard.mortgage.index') }}" @class([
                    'side-menu',
                    'side-menu--active' => request()->routeIs('dashboard.mortgage.*'),
                ])>
                    <div class="side-menu__icon">
                        <i data-feather="box"></i>
                    </div>
                    <div class="side-menu__title">
                        {{ __('breadcrumbs.mortgage') }}
                    </div>
                </a>
            </li>
        @endcan
        @if (has_permissions('view_package', 'view_owner-package', 'view_company-package', 'view_marketer-package'))
            <li>
                <a href="javascript:;" @class([
                    'side-menu',
                    'side-menu--active' =>
                        request()->routeIs('dashboard.package.*') ||
                        request()->routeIs('dashboard.owner-package.*') ||
                        request()->routeIs('dashboard.company-package.*') ||
                        request()->routeIs('dashboard.marketer-package.*'),
                    ' side-menu--open' =>
                        request()->routeIs('dashboard.package.*') ||
                        request()->routeIs('dashboard.owner-package.*') ||
                        request()->routeIs('dashboard.company-package.*') ||
                        request()->routeIs('dashboard.marketer-package.*'),
                ])>
                    <div class="side-menu__icon">
                        <i data-feather="map-pin"></i>
                    </div>
                    <div class="side-menu__title">
                        {{ __('sidebar.packages') }}
                        <div class="side-menu__sub-icon ">
                            <i data-feather="chevron-down"></i>
                        </div>
                    </div>
                </a>
                <ul @class([
                    'side-menu__sub-open' =>
                        request()->routeIs('dashboard.package.*') ||
                        request()->routeIs('dashboard.owner-package.*') ||
                        request()->routeIs('dashboard.company-package.*') ||
                        request()->routeIs('dashboard.marketer-package.*'),
                ])>
                    @can('view_owner-package')
                        <li>
                            <a href="{{ route('dashboard.owner-package.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.owner-package.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="map-pin"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.owner-packages') }} </div>
                            </a>
                        </li>
                    @endcan
                    @can('view_marketer-package')
                        <li>
                            <a href="{{ route('dashboard.marketer-package.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.marketer-package.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="map-pin"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.marketer-packages') }} </div>
                            </a>
                        </li>
                    @endcan
                    @can('view_company-package')
                        <li>
                            <a href="{{ route('dashboard.company-package.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.company-package.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="map-pin"></i></div>
                                <div class="side-menu__title"> {{ __('sidebar.company-packages') }} </div>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endif
        @if (has_permissions('view_ad-feature-package', 'view_settings-ad-feature'))
            <li>
                <a href="javascript:;" @class([
                    'side-menu',
                    'side-menu--active' =>
                        request()->routeIs('dashboard.ad-feature-package.*') ||
                        request()->routeIs('dashboard.settings-ad-license.*'),
                    ' side-menu--open' =>
                        request()->routeIs('dashboard.ad-feature-package.*') ||
                        request()->routeIs('dashboard.settings-ad-license.*'),
                ])>
                    <div class="side-menu__icon">
                        <i data-feather="map-pin"></i>
                    </div>
                    <div class="side-menu__title">
                        رسوم الخدمات
                        <div class="side-menu__sub-icon ">
                            <i data-feather="chevron-down"></i>
                        </div>
                    </div>
                </a>
                <ul @class([
                    'side-menu__sub-open' =>
                        request()->routeIs('dashboard.ad-feature-package.*') ||
                        request()->routeIs('dashboard.settings-ad-license.*'),
                ])>
                    @can('view_ad-feature-package')
                        <li>
                            <a href="{{ route('dashboard.ad-feature-package.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.ad-feature-package.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="map-pin"></i></div>
                                <div class="side-menu__title"> رسوم التميز </div>
                            </a>
                        </li>
                    @endcan
                    @can('view_settings-ad-feature')
                        <li>
                            <a href="{{ route('dashboard.settings-ad-license.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs(
                                    'dashboard.settings-ad-license.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="settings"></i></div>
                                <div class="side-menu__title"> رسوم الترخيص </div>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endif
        @if (has_permissions('view_package_bill'))
            <li>
                <a href="javascript:;" @class([
                    'side-menu',
                    'side-menu--active' =>
                        request()->routeIs('dashboard.package_bills.*') ||
                        request()->routeIs('dashboard.service_bills.*') ||
                        request()->routeIs('dashboard.vat_bills.*'),
                    ' side-menu--open' =>
                        request()->routeIs('dashboard.package_bills.*') ||
                        request()->routeIs('dashboard.service_bills.*') ||
                        request()->routeIs('dashboard.vat_bills.*'),
                ])>
                    <div class="side-menu__icon">
                        <i data-feather="map-pin"></i>
                    </div>
                    <div class="side-menu__title">
                        الفواتير والدفع
                        <div class="side-menu__sub-icon ">
                            <i data-feather="chevron-down"></i>
                        </div>
                    </div>
                </a>
                <ul @class([
                    'side-menu__sub-open' =>
                        request()->routeIs('dashboard.package_bills.*') ||
                        request()->routeIs('dashboard.service_bills.*') ||
                        request()->routeIs('dashboard.vat_bills.*'),
                ])>
                    @can('view_ad-feature-package')
                        <li>
                            <a href="{{ route('dashboard.package_bills.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.package_bills.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="box"></i></div>
                                {{ __('sidebar.package_bills') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.service_bills.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.service_bills.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="box"></i></div>
                                {{ __('breadcrumbs.service_bills') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.vat_bills.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.vat_bills.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="box"></i></div>
                                {{ __('breadcrumbs.vat_bills') }}
                            </a>
                        </li>
                    @endcan

                </ul>
            </li>
        @endif
        @can('view_coupon')
            <li>
                <a href="{{ route('dashboard.coupon.index') }}" @class([
                    'side-menu',
                    'side-menu--active' => request()->routeIs('dashboard.coupon.*'),
                ])>
                    <div class="side-menu__icon"><i data-feather="box"></i></div>
                    <div class="side-menu__title">
                        {{ __('breadcrumbs.coupon') }}
                    </div>
                </a>
            </li>
        @endcan
        {{-- @can('view_transaction')
            <li>
                <a href="{{ route('dashboard.transaction.index') }}" @class([
                    'side-menu',
                    'side-menu--active' => request()->routeIs('dashboard.transaction.*'),
                ])>
                    <div class="side-menu__icon"><i data-feather="box"></i></div>
                    <div class="side-menu__title">
                        {{ __('sidebar.transactions') }}
                    </div>
                </a>
            </li>
        @endcan --}}
        {{-- @can('view_package_bill')
            <li>
                <a href="{{ route('dashboard.package_bills.index') }}" @class([
                    'side-menu',
                    'side-menu--active' => request()->routeIs('dashboard.package_bills.*'),
                ])>
                    <div class="side-menu__icon"><i data-feather="box"></i></div>
                    <div class="side-menu__title">
                        {{ __('sidebar.package_bills') }}
                    </div>
                </a>
            </li>
        @endcan --}}
        @can('view_banner')
            <li>
                <a href="{{ route('dashboard.banner.index') }}" @class([
                    'side-menu',
                    'side-menu--active' => request()->routeIs('dashboard.banner.*'),
                ])>
                    <div class="side-menu__icon"><i data-feather="box"></i></div>
                    <div class="side-menu__title">
                        {{ __('sidebar.banners') }}
                    </div>
                </a>
            </li>
        @endcan
        @can('view_customer-message')
            <li>
                <a href="{{ route('dashboard.customer-message.index') }}" @class([
                    'side-menu',
                    'side-menu--active' => request()->routeIs('dashboard.customer-message.*'),
                ])>
                    <div class="side-menu__icon"><i data-feather="box"></i></div>
                    <div class="side-menu__title">
                        {{ __('sidebar.customer-messages') }}
                    </div>
                </a>
            </li>
        @endcan
        @if (has_permissions('view_messages-template', 'view_messages-group', 'view_messages-message'))
            <li>
                <a href="javascript:;" @class([
                    'side-menu',
                    'side-menu--active' =>
                        request()->routeIs('dashboard.messages-template.*') ||
                        request()->routeIs('dashboard.messages-group.*') ||
                        request()->routeIs('dashboard.messages-message.*'),
                    ' side-menu--open' =>
                        request()->routeIs('dashboard.messages-template.*') ||
                        request()->routeIs('dashboard.messages-group.*') ||
                        request()->routeIs('dashboard.messages-message.*'),
                ])>
                    <div class="side-menu__icon">
                        <i data-feather="box"></i>
                    </div>
                    <div class="side-menu__title">
                        الرسائل
                        <div class="side-menu__sub-icon ">
                            <i data-feather="chevron-down"></i>
                        </div>
                    </div>
                </a>
                <ul @class([
                    'side-menu__sub-open' =>
                        request()->routeIs('dashboard.messages-template.*') ||
                        request()->routeIs('dashboard.messages-group.*') ||
                        request()->routeIs('dashboard.messages-message.*'),
                ])>
                    @can('view_messages-message')
                        <li>
                            <a href="{{ route('dashboard.messages-message.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs(
                                    'dashboard.messages-message.index'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="box"></i></div>
                                {{ __('sidebar.messagesmessage') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.messages-message.excel-users') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs(
                                    'dashboard.messages-message.excel-users'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="box"></i></div>
                                إرسال رسالة في ملف إكسيل
                            </a>
                        </li>
                    @endcan
                    @can('view_messages-template')
                        <li>
                            <a href="{{ route('dashboard.messages-template.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.messages-template.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="box"></i></div>
                                {{ __('sidebar.messagestemplate') }}
                            </a>
                        </li>
                    @endcan
                    @can('view_messages-group')
                        <li>
                            <a href="{{ route('dashboard.messages-group.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.messages-group.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="box"></i></div>
                                {{ __('sidebar.messagesgroup') }}
                            </a>
                        </li>
                    @endcan

                </ul>
            </li>
        @endif
        @can('view_bot-question')
            <li>
                <a href="{{ route('dashboard.bot-question.index') }}" @class([
                    'side-menu',
                    'side-menu--active' => request()->routeIs('dashboard.bot-question.*'),
                ])>
                    <div class="side-menu__icon"><i data-feather="inbox"></i></div>
                    <div class="side-menu__title">
                        {{ __('sidebar.bot-question') }}
                    </div>
                </a>
            </li>
        @endcan
        @can('view_page')
            <li>
                <a href="javascript:;" @class([
                    'side-menu',
                    'side-menu--active' => request()->routeIs('dashboard.page.*'),
                    ' side-menu--open' => request()->routeIs('dashboard.page.*'),
                ])>
                    <div class="side-menu__icon">
                        <i data-feather="layout"></i>
                    </div>
                    <div class="side-menu__title">
                        {{ __('sidebar.pages') }}
                        <div class="side-menu__sub-icon ">
                            <i data-feather="chevron-down"></i>
                        </div>
                    </div>
                </a>
                <ul @class([
                    'side-menu__sub-open' => request()->routeIs('dashboard.page.*'),
                ])>
                    @foreach (__('pages') as $page => $value)
                        <li>
                            <a href="{{ route('dashboard.page.edit', ['page' => $page]) }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.page.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="layout"></i></div>
                                <div class="side-menu__title"> {{ $value }} </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </li>
        @endcan
        @if (has_permissions(
                'view_settings-apis',
                'view_settings-app',
                'view_settings-contact-us',
                'view_settings-free-package',
                'view_settings-ad-feature'))
            <li>
                <a href="javascript:;" @class([
                    'side-menu',
                    'side-menu--active' =>
                        request()->routeIs('dashboard.settings-apis.*') ||
                        request()->routeIs('dashboard.settings-app.*') ||
                        request()->routeIs('dashboard.settings-contact-us.*') ||
                        request()->routeIs('dashboard.settings-free-package.*') ||
                        request()->routeIs('dashboard.settings-ad-feature.*'),
                    ' side-menu--open' =>
                        request()->routeIs('dashboard.settings-apis.*') ||
                        request()->routeIs('dashboard.settings-app.*') ||
                        request()->routeIs('dashboard.settings-contact-us.*') ||
                        request()->routeIs('dashboard.settings-free-package.*') ||
                        request()->routeIs('dashboard.settings-ad-feature.*'),
                ])>
                    <div class="side-menu__icon">
                        <i data-feather="layout"></i>
                    </div>
                    <div class="side-menu__title">
                        {{ __('sidebar.settings') }}
                        <div class="side-menu__sub-icon ">
                            <i data-feather="chevron-down"></i>
                        </div>
                    </div>
                </a>
                <ul @class([
                    'side-menu__sub-open' =>
                        request()->routeIs('dashboard.settings-apis.*') ||
                        request()->routeIs('dashboard.settings-app.*') ||
                        request()->routeIs('dashboard.settings-contact-us.*') ||
                        request()->routeIs('dashboard.settings-free-package.*') ||
                        request()->routeIs('dashboard.settings-ad-license.*'),
                ])>
                    @can('view_settings-apis')
                        <li>
                            <a href="{{ route('dashboard.settings-apis.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.settings-apis.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="settings"></i></div>
                                <div class="side-menu__title"> {{ __('breadcrumbs.settings-apis') }} </div>
                            </a>
                        </li>
                    @endcan
                    @can('view_settings-ad-feature')
                        <li>
                            <a href="{{ route('dashboard.settings-contact-us.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs(
                                    'dashboard.settings-contact-us.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="settings"></i></div>
                                <div class="side-menu__title"> {{ __('breadcrumbs.settings-contact-us') }} </div>
                            </a>
                        </li>
                    @endcan
                    @can('view_settings-app')
                        <li>
                            <a href="{{ route('dashboard.settings-app.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs('dashboard.settings-app.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="settings"></i></div>
                                <div class="side-menu__title"> {{ __('breadcrumbs.settings-app') }} </div>
                            </a>
                        </li>
                    @endcan

                    @can('view_settings-free-package')
                        <li>
                            <a href="{{ route('dashboard.settings-free-package.index') }}" @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs(
                                    'dashboard.settings-free-package.*'),
                            ])>
                                <div class="side-menu__icon"><i data-feather="settings"></i></div>
                                <div class="side-menu__title"> {{ __('breadcrumbs.settings-free-package') }} </div>
                            </a>
                        </li>
                    @endcan
                    <li>
                        <a href="{{ route('dashboard.settings-rent_buy_prices.index') }}"
                            @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs(
                                    'dashboard.settings-rent_buy_prices.*'),
                            ])>
                            <div class="side-menu__icon"><i data-feather="settings"></i></div>
                            <div class="side-menu__title"> {{ __('breadcrumbs.settings-rent_buy_prices') }} </div>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('dashboard.settings-estate_request.index') }}"
                            @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs(
                                    'dashboard.settings-estate_request.*'),
                            ])>
                            <div class="side-menu__icon"><i data-feather="settings"></i></div>
                            <div class="side-menu__title"> {{ __('breadcrumbs.settings-estate_request') }} </div>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('dashboard.settings-invoice_settings.index') }}"
                            @class([
                                'side-menu',
                                'side-menu--active' => request()->routeIs(
                                    'dashboard.settings-invoice_settings.*'),
                            ])>
                            <div class="side-menu__icon"><i data-feather="settings"></i></div>
                            <div class="side-menu__title"> {{ __('breadcrumbs.settings-invoice_settings') }} </div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif
        @can('view_seo')
            <li>
                <a href="{{ route('dashboard.seo.index') }}" @class([
                    'side-menu',
                    'side-menu--active' => request()->routeIs('dashboard.seo.*'),
                ])>
                    <div class="side-menu__icon"><i data-feather="box"></i></div>
                    <div class="side-menu__title">
                        {{ __('sidebar.seo') }}
                    </div>
                </a>
            </li>
        @endcan
    </ul>
</nav>
