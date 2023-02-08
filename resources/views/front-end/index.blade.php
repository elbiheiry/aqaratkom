@extends('front-end.main')
@section('content')
    <div class="main-search">
        <video autoplay loop muted class="myVideo">
            <source src="{{ asset('front-end/segment.mp4') }}" type="video/mp4" />
        </video>
        <!-- end The video -->
        <!-- start search-aqar -->
        <div class="main-content">
            <div class="content">
                <h2>المنصة الحصرية للعقارات</h2>
                <p>في المملكة العربية السعودية</p>
                <form method="" action="">
                    <div class="searchBy">
                        <input type="text" id="theCity" class="form-control"
                            placeholder="البحث باسم المدينة أو القسم " />

                        <button type="submit ">
                            <img src="{{ asset('front-end/images/icons/search.png') }} " />
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <!-- end search-aqar -->
    </div>
    <!--start of categories -->
    <section class="categories">
        <div class="container">
            <div class="the-title">
                <div class="first">
                    <h2>
                        <img style="padding-left: 5px;" src="{{ asset('front-end/images/icons/deal.png') }}" />
                        للبيع والإيجار
                    </h2>
                    <p>احصل علي عقارك بكل سهولة في منصة عقارتكم</p>
                </div>
                <div class="second">
                    <a href="{{ route('front.aqar.index') }}" class="link-style-small">
                        <span>عرض الكل</span>
                    </a>
                </div>
            </div>
            <div class="row">
                @foreach ($categories as $category)
                    <div class="col-lg-4 col-md-6 single"
                        href="{{ route('front.aqar.index', ['category_array[]' => $category->id, 'type' => 'rent']) }}">
                        <div class="cat">
                            <img src="{{ $category->formatted_background }}" class="photo " />
                            <div class="content">
                                <a
                                    href="{{ route('front.aqar.index', ['category_array[]' => $category->id, 'type' => 'rent']) }}">
                                    <img src="{{ $category->formatted_url }}" class="category-icon" />
                                    <span>{{ $category->name }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach


            </div>
        </div>
    </section>
    <!-- end of categories -->
    <!--start of add-aqar -->
    <section class="add-aqar">
        <div class="container">
            <div class="the-title">
                <div class="first">
                    <h2>
                        هل عندك عقار للبيع او للايجار؟
                    </h2>
                    <p>
                        يمكنك تسويق عقارك على موقعنا بكل سهولة، او بإمكانك تفويض فريق وصلت
                        لبيع وتأجير العقار بالنيابة عنك بكل سهولة
                    </p>
                    <a href="{{ route('front.ad.create') }}">أضف عقارك الأن</a>
                </div>
                <div class="second">
                    <a href="{{ route('front.ad.create') }}">
                        <img src="{{ asset('front-end/images/add-property.png') }}" />
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!--end of add-aqar -->

    <!--start of featured-aqars -->
    <section class="featured-aqars">
        <div class="container">
            <div class="the-title">
                <div class="first">
                    <h2>
                        <img style="padding-left: 5px;" src="{{ asset('front-end/images/icons/placeholder.png') }}" />
                        العقارات المضافة حديثا
                    </h2>
                    <p>تصفح أفضل العقارات المضافة حديثا علي منصة عقارتكم</p>
                </div>
                <div class="second">
                    <a href="{{ route('front.aqar.index') }}" class="link-style-small">
                        <span>عرض الكل</span>
                    </a>
                </div>
            </div>
            <div class="row">
                @foreach ($latestAds as $ad)
                    <div class="col-lg-4 col-md-6">
                        <div class="feat hvr-reveal">
                            <figure class="photo hover-effect">
                                <a href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}">
                                    <img src="{{ asset($ad->estate->media->first()->url) }}" class="photo" />
                                </a>
                            </figure>
                            <div class="info">
                                <ul>
                                    <li>
                                        <div class="first">
                                            <p>{{ $ad->estate->title }}</p>
                                        </div>
                                        <div class="second">
                                            <i class="fa-regular fa-eye"></i>
                                            <span>{{ $ad->views }}</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="first">
                                            <p>
                                                <img src="{{ asset('front-end/images/icons/place.png') }}" />
                                                <span>
                                                    {{ $ad->estate->address }}
                                                </span>
                                            </p>
                                        </div>
                                        <div class="second">
                                            <h2>{{ $ad->price }} ريال</h2>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="first">
                                            <img src="{{ asset('front-end/images/icons/plans.png') }}" />

                                            <span>{{ $ad->estate->area }} متر</span>
                                        </div>
                                        <div class="second">
                                            <img src="{{ asset('front-end/images/icons/plans.png') }}" />

                                            <span>{{ $ad->estate->bedroom }} غرف</span>
                                        </div>
                                        <div class="second">
                                            <img src="{{ asset('front-end/images/icons/time.png') }}" />

                                            <span>{{ $ad->formattedAcceptedDate }}</span>
                                        </div>
                                    </li>
                                </ul>
                                <a href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}" class="watch-details">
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
    <!--end of featured-aqars -->

    <!--start of download app -->
    <section class="add-aqar downloadNow">
        <div class="container">
            <div class="the-title">
                <div class="first">
                    <h2>
                        حمل التطبيق الآن
                    </h2>
                    <p>
                        اضغط على الرابط لتحميل تطبيق عقارتكم للهواتف الذكية وتصفح آلاف
                        العقارات المعتمدة من منصة عقارتكم
                    </p>
                    <ul class="d-flex">
                        <li>
<<<<<<< Updated upstream
                            <a href="{{ $settings['app']['google_play']['value'] }}"><img
                                    src="{{ asset('front-end/images/app/PlayStore.png') }}" /></a>
                        </li>
                        <li>
                            <a href="{{ $settings['app']['app_store']['value'] }}"><img
=======

                            <a href="{{ $settings['app']['app_store']['value'] }}" class="hvr-bounce-in"><img
                                    src="{{ asset('front-end/images/app/PlayStore.png') }}" /></a>
                        </li>
                        <li>
                            <a href="{{ $settings['app']['google_play']['value'] }}" class="hvr-bounce-in"><img
>>>>>>> Stashed changes
                                    src="{{ asset('front-end/images/app/AppStore.png') }}" /></a>
                        </li>
                    </ul>
                </div>
                <div class="second">
                    <img src="{{ asset('front-end/images/app/mobile.png') }}" />
                </div>
            </div>
        </div>
    </section>
    <!--end of download app -->
@endsection
@push('custom-script')
    <script>
        document.querySelectorAll('.categories .single').forEach((element) => element.addEventListener('click', () => {
            location.href = element.attributes.href.value;
        }));
    </script>
@endpush
