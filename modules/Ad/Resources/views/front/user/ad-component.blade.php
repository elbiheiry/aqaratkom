<div class="col-md-6">
    <div class="feat">
        <div class="photo">
            <a href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}">
                <img src="{{ asset($ad->estate->media->first()->url) }}">
            </a>
        </div>
        <div class="info">
            <div class="content">
                <p class="title">
                    <a href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}"> {{ $ad->estate->title }}</a>
                </p>
                <p class="sub-title">{{ $ad->estate->address }}</p>
            </div>
            <div class="d-flex" style="padding: 5px 15px; justify-content: space-between">
                <div class="amount">
                    <span><img src="{{ asset('front-end/images/menu (3).png') }}">
                        {{ $ad->estate->category->name }}
                    </span>
                </div>

                <div class="amount">
                    <span><img src="{{ asset('front-end/images/Group 539.png') }}">
                        {{ $ad->formattedAcceptedDate }}
                    </span>
                </div>
                <div class="amount">
                    <span>
                        <img src="{{ asset('front-end/images/Group 44464.svg') }}">
                        {{ $ad->estate->area }} متر
                    </span>
                </div>
            </div>
        </div>
        <div class="d-flex my-ad" style="padding: 0px 15px; justify-content: space-between">
            @if ($ad->is_licensed)
                <div class="verify">
                    <span>مرخص</span>
                </div>
            @else
                <div class="verify unactive">
                    <span>غير مرخص</span>
                </div>
            @endif
            @if ($ad->status->value == 'approved')
                <div class="verify">
                    <span>نشط</span>
                </div>
            @else
                <div class="verify unactive">
                    <span>غير نشط</span>
                </div>
            @endif
            <div class="verify price">
                <p>{{ \number_format($ad->price) }} ريال</p>
            </div>
        </div>
        <div class="d-flex" style="padding: 0px 15px; justify-content: space-between">
            <div class="photo" style="width: 48%;">
                <div class="ad-feat">
                    @if ($ad->is_featured)
                        <a href="javascript:;">
                            <img src="{{ asset('front-end/images/medal.svg') }}">
                            إعلان مميز
                        </a>
                    @else
                        @if ($haveToPay)
                            <a href="{{ route('front.user.ad.show-feature-packages', $ad->uuid) }}">
                                <img src="{{ asset('front-end/images/medal.svg') }}">
                                تميز الإعلان
                            </a>
                        @else
                            <a href="javascript:;" onclick="addFeature('{{ $ad->uuid }}')">
                                <img src="{{ asset('front-end/images/medal.svg') }}">
                                تميز الإعلان
                            </a>
                        @endif
                    @endif
                    {{-- <a href="#" data-bs-toggle="modal" data-bs-target="#highlight">
                        <img src="{{ asset('front-end/images/medal.svg') }}">
                        تميز الإعلان
                    </a> --}}
                </div>
            </div>
            <div class="info" style="width: 48%;">
                <div class="more">
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ asset('front-end/images/icons/option (2).svg') }}">
                            المزيد
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            @if ($ad->status->value == 'approved')
                                <li>
                                    <a class="dropdown-item" href="#" onclick="refresh('{{ $ad->uuid }}')">
                                        تحديث الاعلان
                                    </a>
                                </li>
                            @endif
                            @if ($ad->is_licensed)
                                <li>
                                    <a class="dropdown-item"
                                        href="{{ route('front.ad.edit', ['ad' => $ad->uuid]) }}">تعديل
                                        الاعلان</a>
                                </li>
                            @endif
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
                            @else
                                <li>
                                    <a class="dropdown-item" href="javascript:;"
                                        onclick="activeAd('{{ $ad->uuid }}')">تنشيط الإعلان</a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        {{-- <a href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}" class="watch-details">
            مشاهدة تفاصيل الإعلان
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        @if ($ad->is_featured)
            <div class="featured-ad">إعلان مميز</div>
        @endif --}}

    </div>

</div>
