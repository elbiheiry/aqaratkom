    <!--start of top-header -->
    <header>
        <!--start of top-header -->
        <div class="top-header">
            <p>المنصة الحصرية للعقارات في المملكة</p>
        </div>
        <!--end of top-header -->
        <!--start of navbar -->
        <nav class="navbar navbar-expand-lg navbar-light shadow-navbar" id="nav">
            <div class="container">
                <a class="navbar-brand" href="#"><img src="{{ asset('front-end/images/logo.png') }}" /></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('front.index') ? 'active' : '' }}"
                                aria-current="page" href="{{ route('front.index') }}">
                                الرئيسيه
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('front.companies') ? 'active' : '' }}"
                                href="{{ route('front.companies') }}">الشركات العقارية</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <span>جديد</span>
                                منصة المزادات
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">المؤشرات العقارية</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">المساعدة</a>
                        </li>
                    </ul>
                    <div class="actions">
                        <ul class="d-flex">
                            <li class="add">
                                <a href="#">
                                    <img src="{{ asset('front-end/images/icons/home.png') }}" />
                                    إضافة عقار
                                </a>
                            </li>
                            @guest
                                <li class="login">
                                    <a href="{{ route('front.login') }}">
                                        <img src="{{ asset('front-end/images/icons/user.png') }}" />
                                        تسجيل الدخول
                                    </a>
                                </li>
                            @endguest
                            @auth
                                <li class="dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <img src="{{ auth()->user()->formatted_profile }}" class="profile-img-nav">
                                        {{ auth()->user()->name }}
                                        <i class="fa-solid fa-angle-down"></i>
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown" style="height: auto">
                                        <li><a class="dropdown-item" href="{{ route('front.profile') }}">لوحة التحكم</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('logout') }}">تسجيل خروج</a>
                                        </li>
                                    </ul>
                                </li>
                            @endauth
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        <!--end of navbar -->
    </header>
    <!-- end of top-header -->
