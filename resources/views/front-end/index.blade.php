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
    <section class="featured-services">
        <div class="container">
            <div class="the-title">
                <div class="first">
                    <h2>
                        <img style="padding-left: 5px;" src="{{ asset('front-end/images/group-icon.svg') }}" />
                        خدمات عقاراتكم المميزة
                    </h2>
                    <p>جاهزون لتلبية احتياجاتك بخدماتنا المميزة</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <a href="{{ route('front.aqar.index') }}?type=sell">
                        <div class="service">
                            <div class="parent">
                                <div class="right">
                                    <div class="photo">
                                        <img src="{{ asset('front-end/images/services/Group 44323.svg') }}">
                                    </div>
                                    <div class="content">
                                        <h2>عقارات للبيع</h2>
                                        <p>هل تبحث عن عقار للبيع</p>
                                    </div>
                                </div>
                                <div class="left">
                                    <div class="icon"><i class="fa-solid fa-chevron-left"></i></div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="{{ route('front.aqar.index') }}?type=rent">
                        <div class="service">
                            <div class="parent">
                                <div class="right">
                                    <div class="photo">
                                        <img src="{{ asset('front-end/images/services/Group 44324.svg') }}">
                                    </div>
                                    <div class="content">
                                        <h2>عقارات للإيجار</h2>
                                        <p>هل تبحث عن عقار للإيجار</p>
                                    </div>
                                </div>
                                <div class="left">
                                    <div class="icon"><i class="fa-solid fa-chevron-left"></i></div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>
    <!-- end of featured-services  -->
    <!--start of add-aqar -->
    <section class="add-aqar">
        <div class="container">
            <div class="the-title">
                <div class="first">
                    <h2>
                        هل عندك عقار للبيع او للايجار؟
                    </h2>
                    <p>
                        يمكنك تسويق عقارك على موقعنا بكل سهولة، او بإمكانك تفويض فريق عقاراتكم
                        لبيع وتأجير العقار بالنيابة عنك بكل سهولة
                    </p>
                    @if (auth()->guest() || (auth()->check() && auth()->user()->type != 'customer'))
                        <a href="{{ route('front.ad.create') }}">أضف عقارك الأن</a>
                    @endif

                </div>
                <div class="second">
                    @if (auth()->guest() || (auth()->check() && auth()->user()->type != 'customer'))
                        <a href="{{ route('front.ad.create') }}">
                            <img src="{{ asset('front-end/images/add-property.png') }}" />
                        </a>
                    @else
                        <img src="{{ asset('front-end/images/add-property.png') }}" />
                    @endif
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
                        العقارات المميزة
                    </h2>
                    <p>تصفح أفضل العقارات المميزة علي منصة عقارتكم</p>
                </div>
                <div class="second">
                    <a href="{{ route('front.aqar.index') }}" class="link-style-small">
                        <span>عرض الكل</span>
                    </a>
                </div>
            </div>
            <div class="row">
                @foreach ($latestAds as $ad)
                    <div class="col-lg-4 col-md-6" data-sal-duration="700" data-sal="slide-up">
                        <div class="feat">

                            <div class="photo">
                                @if ($ad->is_licensed)
                                    <a href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}">
                                        <img src="{{ asset($ad->estate->images->first()->url) }}" class="photo" />
                                    </a>
                                @else
                                    <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#not-licensed-ad-modal">
                                        <img src="{{ asset($ad->estate->images->first()->url) }}" class="photo" />
                                    </a>
                                @endif

                            </div>
                            <div class="info">
                                <div class="content">

                                    <p class="title">
                                        @if ($ad->is_licensed)
                                            <a href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}">
                                                {{ $ad->estate->title }}
                                            </a>
                                        @else
                                            <a href="javascript:;" data-bs-toggle="modal"
                                                data-bs-target="#not-licensed-ad-modal">
                                                {{ $ad->estate->title }}
                                            </a>
                                        @endif
                                    </p>
                                    <p class="sub-title">{{ $ad->estate->address }}</p>
                                </div>
                                <div class="d-flex" style="padding:5px 15px; justify-content:space-between">

                                    <div class="amount">
                                        <span><img src="{{ asset('front-end/images/menu (3).png') }}">
                                            {{ $ad->estate->category->name }}</span>
                                    </div>


                                    <div class="amount">
                                        <span><img
                                                src="{{ asset('front-end/images/Group 539.png') }}">{{ $ad->formattedAcceptedDate }}</span>
                                    </div>


                                    <div class="amount">
                                        <span><img
                                                src="{{ asset('front-end/images/Group 44464.svg') }}">{{ $ad->estate->area }}
                                            متر</span>

                                    </div>
                                </div>

                            </div>
                            <div class="d-flex" style="padding:0px 15px; justify-content:space-between">

                                @if ($ad->is_licensed)
                                    <div class="verify">
                                        <span>مرخص</span>
                                    </div>
                                @else
                                    <div class="verify unactive">
                                        <span>غير مرخص</span>
                                    </div>
                                @endif
                                <div class="verify price ">
                                    <p>{{ $ad->price }} ريال</p>
                                </div>

                            </div>

                            @if ($ad->is_licensed)
                                <a href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}" class="watch-details">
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
                            @if ($ad->is_featured)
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
    <!--end of featured-aqars -->

    <!--start of download app -->
    <section class="add-aqar downloadNow" style="margin-top:4rem">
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
                            <a href="{{ $settings['app']['google_play']['value'] }}"><img
                                    src="{{ asset('front-end/images/app/PlayStore.png') }}" /></a>
                        </li>
                        <li>
                            <a href="{{ $settings['app']['app_store']['value'] }}" class="hvr-bounce-in"><img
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
    @include('partials.not-licensed-ads');
    <!--end of download app -->
@endsection
@push('custom-script')
    <script>
        document.querySelectorAll('.categories .single').forEach((element) => element.addEventListener('click', () => {
            location.href = element.attributes.href.value;
        }));
    </script>
@endpush
