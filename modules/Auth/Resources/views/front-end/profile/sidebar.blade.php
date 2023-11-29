                <div class="col-md-4">
                    <div class="personal-data">
                        <div class="infoTitle">
                            <figure class="photo">
                                <img src="{{ auth()->user()->formatted_profile }}" class="profile-img">
                            </figure>
                            <h2>
                                {{ auth()->user()->name }}
                                <img src="{{ asset('front-end/images/correct.png') }}">
                            </h2>
                            <p>عضو {{ auth()->user()->formattedSince }}</p>
                        </div>
                        <ul class="nav nav-pills" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link {{ request()->routeIs('front.profile.ads') ? 'active' : '' }}"
                                    href="{{ route('front.profile.ads') }}">
                                    <img src="{{ asset('front-end/images/profile/Path 2658.png') }}">
                                    إعلاناتي
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link {{ request()->routeIs('front.profile.bids') ? 'active' : '' }}"
                                    href="{{ route('front.profile.bids') }}">
                                    <img src="{{ asset('front-end/images/profile/Group 11061.png') }}">
                                    مزايداتي
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link {{ request()->routeIs('front.favorites') ? 'active' : '' }}"
                                    id="pills-fav-tab" href="{{ route('front.favorites') }}">
                                    <img src="{{ asset('front-end/images/profile/heart (1).png') }}">
                                    المفضلة
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link {{ request()->routeIs('front.profile.subscribtion.show') ? 'active' : '' }}"
                                    href="{{ route('front.profile.subscribtion.show') }}">
                                    <img src="{{ asset('front-end/images/icons/package.png') }}">
                                    باقاتي واشتراكاتي
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link {{ request()->routeIs('front.profile.packages') ? 'active' : '' }}"
                                    href="{{ route('front.profile.packages') }}">
                                    <img src="{{ asset('front-end/images/icons/Group 44610.svg') }}">
                                    الباقات والإشتراكات
                                </a>
                            </li>
                            @if (auth()->user()->type == 'company')
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link {{ request()->routeIs('front.change-data.show') ? 'active' : '' }}"
                                        id="pills-fav-tab" href="{{ route('front.company-profile.show') }}">
                                        <img src="{{ asset('front-end/images/icons/user.png') }}">
                                        بيانات الشركة
                                    </a>
                                </li>
                            @endif
                            <li class="nav-item" role="presentation">
                                <a class="nav-link {{ request()->routeIs('front.change-data.show') ? 'active' : '' }}"
                                    id="pills-update-tab" href="{{ route('front.change-data.show') }}">
                                    <img src="{{ asset('front-end/images/icons/user.png') }}">
                                    تحديث معلوماتي
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link {{ request()->routeIs('front.change-password.show') ? 'active' : '' }}"
                                    id="pills-update-tab" href="{{ route('front.change-password.show') }}">
                                    <img src="{{ asset('front-end/images/icons/hide.png') }}">
                                    تغير كلمة المرور
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link {{ request()->routeIs('front.change-phone.show') ? 'active' : '' }}"
                                    id="pills-update-tab" href="{{ route('front.change-phone.show') }}">
                                    <img src="{{ asset('front-end/images/icons/telephone-call.png') }}">
                                    تغير رقم الجوال
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-update-tab" href="{{ route('logout') }}">
                                    <img src="{{ asset('front-end/images/profile/Layer 12.png') }}">
                                    تسجيل الخروج
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
