<div class="col-md-6">
    <div class="feat">

        <div class="parent d-flex">

            <div class="photo">
                <a href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}">
                    <img src="{{ asset($ad->estate->media->first()->url) }}">
                </a>

                @if (request()->is('user/ad-licence-ajax'))
                    <div class="ad-feat adLicend">

                        @if ($ad->is_licensed)
                            <div class="verify">
                                <span>مرخص</span>
                            </div>
                        @else
                            <a href="#">
                                إعلانك قيد الترخيص </a>
                        @endif
                    </div>
                @else
                    <div class="d-flex">
                        @if ($ad->status->value == 'approved')
                            <div class="verify">
                                <span>نشط</span>
                            </div>
                        @else
                            <div class="verify unactive">
                                <span>غير نشط</span>
                            </div>
                        @endif
                        @if ($ad->is_licensed)
                            <div class="verify">
                                <span>مرخص</span>
                            </div>
                        @else
                            <div class="verify unactive">
                                <span>غير مرخص</span>
                            </div>
                        @endif
                    </div>
                @endif

                <div class="ad-feat">
                    @if (request()->is('user/ad-licence-ajax'))
                        <a href="{{ route('front.profile.licenceRequestState', ['ad' => $ad->uuid]) }}">
                            <img src="{{ asset('front-end/images/medal.svg') }}">
                            تفاصيل الطلب </a>
                    @elseif (request()->is('user/ad-marketing-ajax'))
                        <a href="{{ route('front.user.check-license.show-form') }}">
                            <img src="{{ asset('front-end/images/medal.svg') }}">
                            إضافة الترخيص </a>
                    @else
                        @if ($ad->is_featured)
                            <a href="javascript:;">
                                <img src="{{ asset('front-end/images/medal.svg') }}">
                                إعلان مميز
                            </a>
                        @else
                            <a href="#" data-bs-toggle="modal" data-bs-target="#highlight">
                                <img src="{{ asset('front-end/images/medal.svg') }}">
                                تميز الإعلان
                            </a>
                        @endif

                    @endif
                </div>

            </div>

            <div class="info">
                <p class="title">
                    <a href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}">
                        {{ $ad->estate->title }}
                    </a>
                </p>
                <p class="sub-title">{{ $ad->estate->address }}</p>
                <div class="row">
                    <div class="col-md-6">
                        <div class="amount">
                            <span><img src="{{ asset('front-end/images/menu (3).png') }}">
                                {{ $ad->estate->category->name }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="amount">
                            <span><img src="{{ asset('front-end/images/Group 539.png') }}">
                                {{ $ad->formattedAcceptedDate }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="amount">
                            <span>
                                <img src="{{ asset('front-end/images/Group 44848.svg') }}">
                                {{ $ad->views }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="amount">
                            <span>
                                <img src="{{ asset('front-end/images/Group 44464.svg') }}">
                                {{ $ad->estate->area }} متر
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="price">
                            <p>{{ \number_format($ad->price) }} ريال</p>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="more">
                            <div class="dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="{{ asset('front-end/images/icons/option (2).svg') }}">
                                    المزيد
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    @if ($ad->status->value == 'approved')
                                        <li><a class="dropdown-item" href="javascript:;"
                                                onclick="refresh('{{ $ad->uuid }}')">تحديث
                                                الاعلان</a></li>
                                    @endif
                                    <li><a class="dropdown-item"
                                            href="{{ route('front.ad.edit', ['ad' => $ad->uuid]) }}">تعديل الاعلان</a>
                                    </li>
                                    <li><a class="dropdown-item" href="javascript:;"
                                            onclick="deleteAd('{{ $ad->uuid }}')">حذف الاعلان</a></li>
                                    @if ($ad->status->value == 'approved')
                                        <li>
                                            <a class="dropdown-item" href="javascript:;"
                                                onclick="copyContent('{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}')">مشاركة
                                                الاعلان</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="javascript:;"
                                                onclick="unactiveAd('{{ $ad->uuid }}')">إلغاء تنشيط الإعلان</a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
