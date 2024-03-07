@extends('front-end.main')
@push('custom-head')
    <title>{{ $ad->estate->title }}|{{ $seos['title']['value'] }}</title>
    <meta property="og:title" content="{{ $ad->estate->title }}">
    <meta property="og:type" content="article" />
    <meta property="og:description" content="{{ $ad->estate->title }}">
    <meta property="og:image" content="{{ $ad->estate->media->firstWhere('type', 'image')->formatted_url }}">
    <meta name="twitter:image:alt" content="{{ $ad->estate->title }}">
    <meta property="og:url" content="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}">
@endpush
@section('content')
    <!-- start of breadcramp-->
    <div class="breadcramp">
        <div class="container">
            <ul class="d-flex">
                <li>
                    <a href="{{ route('front.index') }}">الرئسية</a>
                </li>
                >

                <li>
                    <span>{{ $ad->estate->title }}</span>
                </li>
            </ul>
        </div>
    </div>
    <!--end of breadcramp -->

    <!-- start section of mzad-details -->
    <section class="mzad-details theAqarDetails">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="slider">
                        <div class="owl-carousel owl-theme" id="mzadPhotos">
                            @foreach ($ad->estate->media as $media)
                                @if ($media->type == 'image')
                                    <div class="box">
                                        <figure class="photo">
                                            <img src="{{ $media->formatted_url }}">
                                        </figure>
                                    </div>
                                @else
                                    <div class="box">
                                        <video controls>
                                            <source src="{{ $media->formatted_url }}" type="video/mp4">
                                        </video>
                                    </div>
                                @endif
                            @endforeach

                        </div>
                    </div>
                    <input type="hidden" id="lat" value="{{ $ad->estate->lat }}" />
                    <input type="hidden" id="long" value="{{ $ad->estate->long }}" />
                    <div class="description">
                        <p class="title">{{ $ad->estate->title }}</p>
                        <p class="content">
                            {{ $ad->estate->address }}
                            <a href="https://maps.google.com?q={{ $ad->estate->lat }},{{ $ad->estate->long }}">عرض علي
                                الخريطة
                                <i class="fa-solid fa-chevron-left"></i>
                            </a>
                        </p>
                        <p class="title">التفاصيل</p>
                        <p class="content">
                            {{ $ad->estate->description }}
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="d-flex actions">
                        @auth
                            <li>
                                <button onclick="toggleFavorite('{{ $ad->uuid }}','ad')"
                                    data-favorite="{{ $isFavorite ? '1' : '0' }}">
                                    <span id="favorite" class="{{ $isFavorite ? 'd-none' : '' }}">
                                        <i class="fa-regular fa-heart"></i>
                                    </span>
                                    <span id="unfavorite" class="{{ $isFavorite ? '' : 'd-none' }}">
                                        <i class="fa-solid fa-heart"></i>
                                    </span>
                                    المفضلة
                                </button>
                            </li>
                        @endauth
                        <li>
                            <button onclick="copyContent(location.href)">
                                <i class="fa-solid fa-share"></i>
                                مشاركة
                            </button>
                        </li>
                        {{-- <li>
                                <button>
                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                    إبلاع عن العقار
                                </button>
                            </li> --}}
                    </ul>
                    <div class="mzadPeriod aqarperiod">
                        <h2 class="price">
                            {{ \number_format($ad->price) }}
                            <span>ر.س</span>
                        </h2>
                        <p class="sub">
                            {{ ceil($ad->price / $ad->estate->area) }} ر.س/متر
                        </p>
                        <ul class="d-flex extraData">
                            <li>
                                <img src="{{ asset('front-end/images/icons/Group 702.png') }}">
                                {{ $ad->is_licensed ? 'مرخص' : 'غير مرخص' }}
                            </li>
                            <li>
                                <span>تمت المشاهدة</span>
                            </li>
                            <li>{{ $ad->views }}</li>
                        </ul>
                        <ul class="d-flex">
                            <li>{{ $ad->type == 'sell' ? 'للبيع' : 'للايجار' }}</li>
                            @if ($ad->is_furniture)
                                <li>مفروشه</li>
                            @else
                                <li> غير مفروشه</li>
                            @endif
                            <li>{{ $ad->estate->category->name }}</li>

                        </ul>
                        @if ($ad->is_licensed)
                            <div class="infoAdLicense">
                                <h2>معلومات ترخيص الإعلان</h2>
                                <div class="parent d-flex">
                                    <div class="title">
                                        <p>رقم ترخيص الإعلان</p>
                                    </div>
                                    <div class="number">
                                        <img src="{{ asset('front-end/images/icons/license.png') }}">
                                        <span>{{ $ad->license_number }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="call d-flex">
                            @if (auth()->check() && auth()->user()->is_authorized)
                                <div class="whatsapp">
                                    <a
                                        href="https://wa.me/{{ \str_replace('+', '', \get_whatsapp_number($ad->owner)) }}?text=السلام عليكم %0Aاتواصل معك بخصوص إعلانكم على موقع عقاراتكم %0A({{ $ad->estate->title }})
                                    %0A{{ $ad->shareLink }}">
                                        <img src="{{ asset('front-end/images/icons/whatsapp.svg') }}" />
                                        واتساب
                                    </a>
                                </div>
                            @endif
                            @if (auth()->check() && auth()->user()->is_authorized)
                                <div class="phone">
                                    <a href="tel:{{ get_contact_number($ad->owner) }}">
                                        <i class="fa-solid fa-phone-volume"></i>
                                        اتصل بنا
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                {{-- <div class="col-md-4">

                    <div class="mzadPeriod aqarperiod">
                        <h2 class="price">
                            {{ \number_format($ad->price) }}
                            <span>ر.س</span>
                        </h2>
                        <p class="sub">
                            {{ ceil($ad->price / $ad->estate->area) }} ر.س/متر
                        </p>
                        <ul class="d-flex">
                            <li>{{ $ad->formattedStatus }}</li>
                            <li>
                                <img src="{{ asset('front-end/images/newIcons/view.png') }} " />
                                {{ $ad->views }}
                            </li>
                            <li>
                                <img src="{{ asset('front-end/images/newIcons/Group 546.png') }} " />
                                {{ $ad->estate->category->name }}
                            </li>

                        </ul>
                        <div class="words">
                            <h2>تسويق وإدارة العقار من قبل الوسيط</h2>
                            <p>
                                الرقم المرجعي {{ $ad->id }} | خر تحديث: منذ {{ $ad->formattedAcceptedDate }}
                                @if ($ad->license_number)
                                    <br>
                                    رقم المعلن بالهيئة العامة للعقار : {{ $ad->license_number }}
                                @endif
                            </p>
                        </div>
                        <div class="call d-flex">
                            <div class="whatsapp">
                                <a href="https://wa.me/{{ \str_replace('+', '', \get_whatsapp_number($ad->owner)) }}?text=السلام عليكم %0Aاتواصل معك بخصوص إعلانكم على موقع عقاراتكم %0A({{ $ad->estate->title }})
                                    %0A{{ $ad->shareLink }}"
                                    target="_blank">
                                    <img src="{{ asset('front-end/images/icons/whatsapp.svg') }}">
                                    واتساب
                                </a>
                            </div>
                            <div class="phone">
                                <a href="tel:{{ get_contact_number($ad->owner) }}" target="_blank">
                                    <i class="fa-solid fa-phone-volume"></i>
                                    اتصل بنا
                                </a>
                            </div>
                        </div>
                    </div>

                </div> --}}
            </div>
        </div>
    </section>
    <!-- end section of mzad-details -->

    <!-- start section of aqarDescription -->
    <section class="aqarDescription">
        <div class="container">
            <div class="row">

                @if ($ad->has_new_details)
                    <div class="col-12 row" id="ad-details">
                        <div class="col-12 row" style="padding:0;">
                            <p class="head-title">معلومات الإعلان في الهيئة العامة للعقار</p>
                        </div>
                        @foreach ($newDetails as $key => $detail)
                            @if ($detail['name'] != 'qr_code')
                                @if ($key % 2 == 0)
                                    <div class="col-12 row
                                details-row">
                                @endif
                                <div class="col-md-6 d-flex justify-content-between">
                                    <label>{{ $detail['name'] }}</label><span>{{ $detail['value'] }}</span>
                                </div>
                                @if ($key % 2 == 1 || $key == count($newDetails) - 2)
                    </div>
                @endif
                @endforeach
                @endif
                <div class="col-12 mt-3 mb-2"></div>
                <div class="col-md-4 ">

                    <div class="qr-code card">
                        <h5 class="mb-2">رمز الإستجابة السريعة</h3>
                            <img src="{{ end($newDetails)['value'] }}">
                            <a href="{{ end($newDetails)['value'] }}" download> <svg xmlns="http://www.w3.org/2000/svg"
                                    width="26.234" height="26.673" viewBox="0 0 26.234 26.673">
                                    <g id="download" transform="translate(-4.213 -0.003)">
                                        <path id="Path_3076" data-name="Path 3076"
                                            d="M10.566,0H24.094a6.371,6.371,0,0,1,6.353,6.353V20.323a6.372,6.372,0,0,1-6.353,6.353H10.566a6.372,6.372,0,0,1-6.353-6.353V6.356A6.371,6.371,0,0,1,10.566,0Z"
                                            fill="#262f6a" fill-rule="evenodd" />
                                        <path id="Path_3077" data-name="Path 3077"
                                            d="M153.055,111.872h10.223a.234.234,0,0,1,.235.235v1.305a.234.234,0,0,1-.235.235H153.055a.234.234,0,0,1-.235-.235v-1.305A.234.234,0,0,1,153.055,111.872ZM158,110.377l-5.028-5.03a.612.612,0,0,1-.171-.317.618.618,0,0,1,.608-.738h2.372V97.326a.234.234,0,0,1,.235-.235h4.3a.235.235,0,0,1,.235.235v6.966h2.372a.622.622,0,0,1,.608.738.612.612,0,0,1-.171.317l-5.028,5.03A.235.235,0,0,1,158,110.377Z"
                                            transform="translate(-140.837 -92.03)" fill="#fff" />
                                    </g>
                                </svg>
                                تحميل الرمز الشريطي</a>
                            <img src="{{ asset('front-end/images/authority-logo.png') }}" />
                    </div>
                </div>
                <div class="col-md-8">
                    @include('ad::front.map')
                </div>
            @else
                <div class="col-md-4">
                    <div class="info">
                        <h2 class="title">مواصفات العقار</h2>
                        <ul>
                            <li class="d-flex">
                                <div class="right">
                                    <p>المساحه</p>
                                </div>
                                <div class="left">
                                    <p>
                                        <span>{{ $ad->estate->area }}</span>
                                        متر
                                    </p>
                                </div>
                            </li>
                            @if ($ad->estate->bedroom)
                                <li class="d-flex">
                                    <div class="right">
                                        <p>عدد الغرف</p>
                                    </div>
                                    <div class="left">
                                        <p>
                                            <span>{{ $ad->estate->bedroom }}</span>
                                            غرف
                                        </p>
                                    </div>
                                </li>
                            @endif
                            @if ($ad->estate->age)
                                <li class="d-flex">
                                    <div class="right">
                                        <p> عمر العقار</p>
                                    </div>
                                    <div class="left">
                                        <p>
                                            <span>{{ $ad->estate->age }}</span>
                                            سنة
                                        </p>
                                    </div>
                                </li>
                            @endif
                            @foreach ($ad->estate->details as $detail)
                                <li class="d-flex">
                                    <div class="right">
                                        <p>{{ $detail->attribute->name }}</p>
                                    </div>
                                    <div class="left">
                                        <p>
                                            <span>{{ $detail->attributeValue?->value ?? $detail->value['value'] }}</span>
                                            {{ $detail->attribute->unit }}
                                        </p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="col-md-8">
                    @include('ad::front.map')
                </div>
                @endif
            </div>
        </div>
    </section>
    <section class="featured-aqars">
        <div class="container">
            <div class="the-title">
                <div class="first">
                    <h2>
                        {{-- <img style="padding-left: 5px;" src="{{ asset('front-end/images/icons/placeholder.png') }}" /> --}}
                        العقارات المجاورة
                    </h2>
                    <p class="d-inline">
                        عقارات بالقرب من هذا العقار
                    </p>
                </div>
                <div class="second">
                    <a href="{{ route('front.aqar.index') . '?city=' . $ad->estate->city_id . '&neighborhood=' . $ad->estate->neighborhood_id }}"
                        class="link-style-small"><span>عرض الكل</span></a>
                </div>
            </div>
            <div class="row">
                @foreach ($nearbyAds as $nearbyAd)
                    <div class="col-lg-4 col-md-6" data-sal-duration="700" data-sal="slide-up">
                        <div class="feat">

                            <div class="photo">
                                @if ($nearbyAd->is_licensed)
                                    <a href="{{ route('front.aqar.show', ['ad' => $nearbyAd->uuid]) }}">
                                        <img src="{{ asset($nearbyAd->estate->images->first()->url) }}" class="photo" />
                                    </a>
                                @else
                                    <a href="javascript:;" data-bs-toggle="modal"
                                        data-bs-target="#not-licensed-ad-modal">
                                        <img src="{{ asset($nearbyAd->estate->images->first()->url) }}" class="photo" />
                                    </a>
                                @endif

                            </div>
                            <div class="info">
                                <div class="content">

                                    <p class="title">
                                        @if ($nearbyAd->is_licensed)
                                            <a href="{{ route('front.aqar.show', ['ad' => $nearbyAd->uuid]) }}">
                                                {{ $nearbyAd->estate->title }}
                                            </a>
                                        @else
                                            <a href="javascript:;" data-bs-toggle="modal"
                                                data-bs-target="#not-licensed-ad-modal">
                                                {{ $nearbyAd->estate->title }}
                                            </a>
                                        @endif
                                    </p>
                                    <p class="sub-title">{{ $nearbyAd->estate->address }}</p>
                                </div>
                                <div class="d-flex" style="padding:5px 15px; justify-content:space-between">

                                    <div class="amount">
                                        <span><img src="{{ asset('front-end/images/menu (3).png') }}">
                                            {{ $nearbyAd->estate->category->name }}</span>
                                    </div>


                                    <div class="amount">
                                        <span><img
                                                src="{{ asset('front-end/images/Group 539.png') }}">{{ $nearbyAd->formattedAcceptedDate }}</span>
                                    </div>


                                    <div class="amount">
                                        <span><img
                                                src="{{ asset('front-end/images/Group 44464.svg') }}">{{ $nearbyAd->estate->area }}
                                            متر</span>

                                    </div>
                                </div>

                            </div>
                            <div class="d-flex" style="padding:0px 15px; justify-content:space-between">

                                @if ($nearbyAd->is_licensed)
                                    <div class="verify">
                                        <span>مرخص</span>
                                    </div>
                                @else
                                    <div class="verify unactive">
                                        <span>غير مرخص</span>
                                    </div>
                                @endif
                                <div class="verify price ">
                                    <p>{{ $nearbyAd->price }} ريال</p>
                                </div>

                            </div>

                            @if ($nearbyAd->is_licensed)
                                <a href="{{ route('front.aqar.show', ['ad' => $nearbyAd->uuid]) }}"
                                    class="watch-details">
                                    مشاهدة تفاصيل الإعلان
                                    <i class="fa-solid fa-arrow-left"></i>
                                </a>
                            @else
                                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#not-licensed-ad-modal"
                                    class="watch-details">
                                    مشاهدة تفاصيل الإعلان
                                    <i class="fa-solid fa-arrow-left"></i>
                                </a>
                            @endif
                            @if ($nearbyAd->is_featured)
                                <div class="featured-ad">
                                    إعلان مميز
                                </div>
                            @endif

                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @include('partials.not-licensed-ads');
@endsection
@push('custom-script')
    <script src="{{ asset('front-end/js/clipboard.js') }}"></script>
    <script src="{{ asset('front-end/js/favorite.js') }}"></script>
    <script async
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSji4f8rxgtuD-JnkBgm4jrIUaXkFDyCw&callback=initMap&v=weekly&libraries=places">
    </script>
    @include('ad::front.nearby-scripts')
@endpush
@push('custom-style')
    <style>
        #nearby-places {
            height: 400px;
        }

        .nearby ul li.active {
            color: #262F6A;

        }

        .head-title {
            background-color: #262F6A;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .details-row {
            color: #000;
            padding: 5px 10px;
        }

        .details-row:nth-child(2n) {
            background-color: #00000052;
        }

        .details-row:nth-child(2n+1) {
            background-color: #FAFAFA;
        }

        .head-title {
            color: #fff;
            text-align: center;
            padding: 10px 0;
        }

        .qr-code {
            background: #FFFFFF 0% 0% no-repeat padding-box;
            box-shadow: 0px 3px 6px #00000029;
            border-radius: 32px;
            text-align: center;
            display: flex;
            align-items: center;
            padding: 2rem 3rem;
        }

        .qr-code img:first-of-type {
            width: 10rem;
        }

        .qr-code a {
            margin-top: 1rem;
            margin-bottom: 1.2rem;
            padding: 0.5rem 0.7rem;
            color: #262F6A;
            background: #262F6A17 0% 0% no-repeat padding-box;
            display: flex;
            justify-content: space-between;
            width: 13rem;
            border-radius: 18px;
        }
    </style>
@endpush
