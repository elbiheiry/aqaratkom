@extends('front-end.main')
@push('custom-head')
    <title>{{ $ad->estate->title }}|عقارتكم</title>
    <meta property="og:title" content="{{ $ad->estate->title }}">
    <meta property="og:type" content="article" />
    <meta property="og:description" content="{{ $ad->estate->title }}">
    <meta property="og:image" content="{{ $ad->estate->media->firstWhere('type', 'image')->formatted_url }}">
    <meta name="twitter:image:alt" content="{{ $ad->estate->title }}">
    <meta property="og:site_name" content="عقارتكم">
    <meta property="og:url" content="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}">
    <meta name="twitter:card" content="summary_large_image">
@endpush
@section('content')
    <!-- start of breadcramp-->
    <div class="breadcramp">
        <div class="container">
            <ul class="d-flex">
                <li>
                    <a href="#">الرئسية</a>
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
                    <ul class="d-flex features">
                        <li>
                            <img src="{{ asset('front-end/images/icons/true.png') }}">
                            <span>معتمد</span>
                        </li>
                        <li>
                            <span>تمت المشاهدة</span>
                        </li>
                    </ul>
                    <div class="description">
                        <p class="title">{{ $ad->estate->title }}</p>
                        <p class="content">
                            {{ $ad->estate->address }}
                            <a href="#">عرض علي الخريطة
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
                                <button onclick="toggleFavorite('{{ $ad->uuid }}','ad')">
                                    <i class="fa-regular fa-heart"></i>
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
                        <ul class="d-flex">
                            <li>{{ $ad->formattedStatus }}</li>
                            <li>{{ $ad->views }}</li>
                            <li>{{ $ad->estate->category->name }}</li>
                            @if ($ad->is_furniture)
                                <li>مفروشه</li>
                            @else
                                <li> غير مفروشه</li>
                            @endif
                        </ul>
                        <div class="words">
                            <h2>تسويق وإدارة العقار من قبل الوسيط</h2>
                            <p>
                                الرقم المرجعي {{ $ad->uuid }} | خر تحديث: منذ {{ $ad->formattedAcceptedDate }}
                                {{-- <br> --}}
                                {{-- رقم المعلن بالهيئة العامة للعقار : 5272507 --}}
                            </p>
                        </div>
                        <div class="call d-flex">
                            <div class="whatsapp">
                                <a href="https://wa.me/{{ \str_replace('+', '', \get_whatsapp_number($ad->owner)) }}"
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

                </div>
            </div>
        </div>
    </section>
    <!-- end section of mzad-details -->

    <!-- start section of aqarDescription -->
    <section class="aqarDescription">
        <div class="container">
            <div class="row">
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
            </div>
        </div>
    </section>
    <section class="featured-aqars">
        <div class="container">
            <div class="the-title">
                <div class="first">
                    <h2>
                        <img style="padding-left: 5px;" src="{{ asset('front-end/images/icons/placeholder.png') }}" />
                        العقارات المجاورة
                    </h2>
                    <p>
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
                        <div class="feat hvr-reveal">
                            <figure class="photo hover-effect">
                                <a href="{{ route('front.aqar.show', ['ad' => $nearbyAd->uuid]) }}">
                                    <img src="{{ asset($nearbyAd->estate->media->first()->url) }}"
                                        style="height: 250px;" />
                                </a>
                            </figure>
                            <div class="info">
                                <ul>
                                    <li>
                                        <div class="first">
                                            <p>{{ $nearbyAd->estate->title }}</p>
                                        </div>
                                        <div class="second">
                                            <i class="fa-regular fa-eye"></i>
                                            <span>{{ $nearbyAd->views }}</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="first">
                                            <img src="{{ asset('front-end/images/icons/place.png') }}" />
                                            <span>
                                                {{ $nearbyAd->estate->address }}
                                            </span>
                                        </div>
                                        <div class="second">
                                            <h2>{{ \number_format($nearbyAd->price) }} ريال</h2>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="first">
                                            <img src="{{ asset('front-end/images/icons/plans.png') }}" />

                                            <span>{{ $nearbyAd->estate->area }} متر</span>
                                        </div>
                                        @if ($nearbyAd->estate->bedroom)
                                            <div class="second">
                                                <img src="{{ asset('front-end/images/icons/plans.png') }}" />

                                                <span>{{ $nearbyAd->estate->bedroom }}</span>
                                            </div>
                                        @endif
                                        <div class="second">
                                            <img src="{{ asset('front-end/images/icons/time.png') }}" />

                                            <span>{{ $nearbyAd->formattedAcceptedDate }}</span>
                                        </div>
                                    </li>
                                </ul>
                                <a href="{{ route('front.aqar.show', ['ad' => $nearbyAd->uuid]) }}"
                                    class="watch-details">
                                    مشاهدة تفاصيل الإعلان
                                    <i class="fa-solid fa-arrow-left"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
@push('custom-script')
    <script src="{{ asset('front-end/js/clipboard.js') }}"></script>
    <script src="{{ asset('front-end/js/favorite.js') }}"></script>
    <script async
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSji4f8rxgtuD-JnkBgm4jrIUaXkFDyCw&callback=initMap&v=weekly&libraries=places">
    </script>

    <script>
        const icons = {
            mosque: "{{ asset('icons_map/Mosque.svg') }}",
            food: "{{ asset('icons_map/food.svg') }}",
            home: "{{ asset('icons_map/home.svg') }}",
            hospital: "{{ asset('icons_map/hospital.svg') }}",
            school: "{{ asset('icons_map/school.svg') }}",
            market: "{{ asset('icons_map/market.svg') }}",
        }
        let map;
        let service;
        let infowindow;
        let markers = [];
        let center;
        let currentType = "market";
        const lat = parseFloat(document.querySelector("#lat").value);
        const lng = parseFloat(document.querySelector("#long").value);
        const nearbyButtons = document.querySelectorAll(".nearby-buttons");

        function initMap() {
            center = new google.maps.LatLng(lat, lng);
            infowindow = new google.maps.InfoWindow();
            map = new google.maps.Map(document.getElementById("nearby-places"), {
                center: center,
                zoom: 15,
            });
            placeHomeMarker();
            service = new google.maps.places.PlacesService(map);
            filterPlaces("market", 0);
        }

        function filterPlaces(type, index) {
            currentType = type;
            var request = {
                location: center,
                radius: "1500",
                type: [type],
            };

            currentButton = nearbyButtons[index].parentElement;

            if (currentButton.classList.contains("active")) {
                currentButton.classList.remove("active");
                clearMarkers();
            } else {
                console.log('clicked')
                currentButton.classList.add("active");
                service.nearbySearch(request, callback);
            }



        }

        function callback(results, status) {
            if (status == google.maps.places.PlacesServiceStatus.OK) {
                for (var i = 0; i < results.length; i++) {
                    createMarker(results[i]);
                }
            }
        }

        function clearMarkers() {

            for (let i = 0; i < markers.length; i++) {
                let marker = markers[i];
                if (marker.type == currentType) {
                    marker.setMap(null);
                    // markers.splice(i, 1);
                }
            }

        }

        function createMarker(place) {
            if (!place.geometry || !place.geometry.location) return;
            let marker = new google.maps.Marker({
                map,
                position: place.geometry.location,
                icon: icons[currentType],
            });
            marker.type = currentType;
            markers.push(marker);
            google.maps.event.addListener(marker, "click", () => {
                infowindow.setContent(place.name || "");
                infowindow.open(map, marker);
            });
        }

        function placeHomeMarker() {
            const marker = new google.maps.Marker({
                map,
                position: center,
                icon: icons["home"],
            });

            google.maps.event.addListener(marker, "click", () => {
                infowindow.setContent(
                    `<div class="mapFilter"><div class="photo"><img src="{{ asset($ad->estate->media->first()->url) }}"></div><div class="words"><h2>فيلا للبيع حي النرجس</h2><h2 class="location">النرجس ، شمال ، الرياض</h2><h2 class="size">350 متر</h2><h2 class="time">تم إضافتها قبل 16 يوم</h2><h2 class="price">350 الف رس</h2></div></div><ul class="d-flex mapLinks"><li><a href="#">واتساب <img src="{{ asset('front-end/images/icons/whatsapp.svg') }}"/></a></li><li><a href="#">حجز موعد <i class="fa-solid fa-calendar-days"></i></a></li><li><a href="#">اتصل بنا <i class="fa-solid fa-phone-volume"></i></a></li></ul>`
                );
                infowindow.open(map, marker);
            });
        }

        window.initMap = initMap;
    </script>
@endpush
@push('custom-style')
    <style>
        #nearby-places {
            height: 400px;
        }

        .nearby ul li.active {
            color: #262F6A;

        }
    </style>
@endpush
