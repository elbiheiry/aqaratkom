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
        <div class="d-flex" style="padding: 0px 15px; justify-content: space-between">
            <div class="photo" style="width: 48%;">
                <div class="ad-feat">
                    @if ($ad->is_licensed)
                        <span class="licence">مرخص</span>
                    @else
                        <span class="licence">إعلانك قيد الترخيص</span>
                    @endif
                </div>
            </div>
            <div class="info" style="width: 48%;">
                <div class="more">
                    <p>{{ \number_format($ad->price) }} ريال</p>
                </div>

            </div>
        </div>
        <div class="d-flex" style="padding: 0px 15px; justify-content: space-between">
            <div class="photo" style="width: 48%;">
                <div class="ad-feat">
                    <a href="{{ route('front.profile.licenceRequestState', ['ad' => $ad->uuid]) }}">
                        <img src="{{ asset('front-end/images/Layer 56.svg') }}">
                        تفاصيل الطلب </a>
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
                            @if ($ad->status->value != 'approved')
                                <li>
                                    <a class="dropdown-item"
                                        href="{{ route('front.user.ad-license.show-pay-fees', ['ad' => $ad->uuid]) }}">
                                        دفع الفاتورة
                                    </a>
                                </li>
                            @endif
                            @if ($ad->status->value == 'approved')
                                <li>
                                    <a class="dropdown-item" href="#" onclick="refresh('{{ $ad->uuid }}')">
                                        تحديث الاعلان
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a class="dropdown-item" href="{{ route('front.ad.edit', ['ad' => $ad->uuid]) }}">تعديل
                                    الاعلان</a>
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
    </div>
</div>
