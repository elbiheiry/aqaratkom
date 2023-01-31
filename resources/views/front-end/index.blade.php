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
                    <a href="#">
                        <img src="{{ asset('front-end/images/add-property.png') }}" />
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!--end of add-aqar -->

    <!--start of featured-aqars -->
    {{-- <section class="featured-aqars">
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
                    <a href="#">عرض الكل</a>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="feat">
                        <a href="#">
                            <img src="{{ asset('front-end/images/building/home2.png') }}" class="photo" />
                        </a>
                        <div class="info">
                            <ul>
                                <li>
                                    <div class="first">
                                        <p>شقة للإيجار بالرياض</p>
                                    </div>
                                    <div class="second">
                                        <i class="fa-regular fa-eye"></i>
                                        <span>3542</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="first">
                                        <img src="images/icons/place.png" />
                                        <span>
                                            الرياض - حي النرجس
                                        </span>
                                    </div>
                                    <div class="second">
                                        <h2>1750000 ريال</h2>
                                    </div>
                                </li>
                                <li>
                                    <div class="first">
                                        <img src="images/icons/plans.png" />

                                        <span>500 متر</span>
                                    </div>
                                    <div class="second">
                                        <img src="images/icons/plans.png" />

                                        <span>3 غرف</span>
                                    </div>
                                    <div class="second">
                                        <img src="images/icons/time.png" />

                                        <span>منذ شهرين</span>
                                    </div>
                                </li>
                            </ul>
                            <a href="#" class="watch-details">
                                مشاهدة تفاصيل الإعلان
                                <i class="fa-solid fa-arrow-left"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feat">
                        <a href="#">
                            <img src="images/building/home3.png" class="photo" />
                        </a>
                        <div class="info">
                            <ul>
                                <li>
                                    <div class="first">
                                        <p>شقة للإيجار بالرياض</p>
                                    </div>
                                    <div class="second">
                                        <i class="fa-regular fa-eye"></i>
                                        <span>3542</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="first">
                                        <img src="images/icons/place.png" />
                                        <span>
                                            الرياض - حي النرجس
                                        </span>
                                    </div>
                                    <div class="second">
                                        <h2>1750000 ريال</h2>
                                    </div>
                                </li>
                                <li>
                                    <div class="first">
                                        <img src="images/icons/plans.png" />

                                        <span>500 متر</span>
                                    </div>
                                    <div class="second">
                                        <img src="images/icons/plans.png" />

                                        <span>3 غرف</span>
                                    </div>
                                    <div class="second">
                                        <img src="images/icons/time.png" />

                                        <span>منذ شهرين</span>
                                    </div>
                                </li>
                            </ul>
                            <a href="#" class="watch-details">
                                مشاهدة تفاصيل الإعلان
                                <i class="fa-solid fa-arrow-left"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feat">
                        <a href="#">
                            <img src="images/building/home4.png" class="photo" />
                        </a>
                        <div class="info">
                            <ul>
                                <li>
                                    <div class="first">
                                        <p>شقة للإيجار بالرياض</p>
                                    </div>
                                    <div class="second">
                                        <i class="fa-regular fa-eye"></i>
                                        <span>3542</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="first">
                                        <img src="images/icons/place.png" />
                                        <span>
                                            الرياض - حي النرجس
                                        </span>
                                    </div>
                                    <div class="second">
                                        <h2>1750000 ريال</h2>
                                    </div>
                                </li>
                                <li>
                                    <div class="first">
                                        <img src="images/icons/plans.png" />

                                        <span>500 متر</span>
                                    </div>
                                    <div class="second">
                                        <img src="images/icons/plans.png" />

                                        <span>3 غرف</span>
                                    </div>
                                    <div class="second">
                                        <img src="images/icons/time.png" />

                                        <span>منذ شهرين</span>
                                    </div>
                                </li>
                            </ul>
                            <a href="#" class="watch-details">
                                مشاهدة تفاصيل الإعلان
                                <i class="fa-solid fa-arrow-left"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feat">
                        <a href="#">
                            <img src="images/building/home4.png" class="photo" />
                        </a>
                        <div class="info">
                            <ul>
                                <li>
                                    <div class="first">
                                        <p>شقة للإيجار بالرياض</p>
                                    </div>
                                    <div class="second">
                                        <i class="fa-regular fa-eye"></i>
                                        <span>3542</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="first">
                                        <img src="images/icons/place.png" />
                                        <span>
                                            الرياض - حي النرجس
                                        </span>
                                    </div>
                                    <div class="second">
                                        <h2>1750000 ريال</h2>
                                    </div>
                                </li>
                                <li>
                                    <div class="first">
                                        <img src="images/icons/plans.png" />

                                        <span>500 متر</span>
                                    </div>
                                    <div class="second">
                                        <img src="images/icons/plans.png" />

                                        <span>3 غرف</span>
                                    </div>
                                    <div class="second">
                                        <img src="images/icons/time.png" />

                                        <span>منذ شهرين</span>
                                    </div>
                                </li>
                            </ul>
                            <a href="#" class="watch-details">
                                مشاهدة تفاصيل الإعلان
                                <i class="fa-solid fa-arrow-left"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feat">
                        <a href="#">
                            <img src="images/building/home5.png" class="photo" />
                        </a>
                        <div class="info">
                            <ul>
                                <li>
                                    <div class="first">
                                        <p>شقة للإيجار بالرياض</p>
                                    </div>
                                    <div class="second">
                                        <i class="fa-regular fa-eye"></i>
                                        <span>3542</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="first">
                                        <img src="images/icons/place.png" />
                                        <span>
                                            الرياض - حي النرجس
                                        </span>
                                    </div>
                                    <div class="second">
                                        <h2>1750000 ريال</h2>
                                    </div>
                                </li>
                                <li>
                                    <div class="first">
                                        <img src="images/icons/plans.png" />

                                        <span>500 متر</span>
                                    </div>
                                    <div class="second">
                                        <img src="images/icons/plans.png" />

                                        <span>3 غرف</span>
                                    </div>
                                    <div class="second">
                                        <img src="images/icons/time.png" />

                                        <span>منذ شهرين</span>
                                    </div>
                                </li>
                            </ul>
                            <a href="#" class="watch-details">
                                مشاهدة تفاصيل الإعلان
                                <i class="fa-solid fa-arrow-left"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feat">
                        <a href="#">
                            <img src="images/building/home6.png" class="photo" />
                        </a>
                        <div class="info">
                            <ul>
                                <li>
                                    <div class="first">
                                        <p>شقة للإيجار بالرياض</p>
                                    </div>
                                    <div class="second">
                                        <i class="fa-regular fa-eye"></i>
                                        <span>3542</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="first">
                                        <img src="images/icons/place.png" />
                                        <span>
                                            الرياض - حي النرجس
                                        </span>
                                    </div>
                                    <div class="second">
                                        <h2>1750000 ريال</h2>
                                    </div>
                                </li>
                                <li>
                                    <div class="first">
                                        <img src="images/icons/plans.png" />

                                        <span>500 متر</span>
                                    </div>
                                    <div class="second">
                                        <img src="images/icons/plans.png" />

                                        <span>3 غرف</span>
                                    </div>
                                    <div class="second">
                                        <img src="images/icons/time.png" />

                                        <span>منذ شهرين</span>
                                    </div>
                                </li>
                            </ul>
                            <a href="#" class="watch-details">
                                مشاهدة تفاصيل الإعلان
                                <i class="fa-solid fa-arrow-left"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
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
                        اضغط على الرابط لتحميل تطبيق وصلت للهواتف الذكية وتصفح آلاف
                        العقارات المعتمدة من منصة عقارتكم
                    </p>
                    <ul class="d-flex">
                        <li>
                            <a href="#"><img src="{{ asset('front-end/images/app/PlayStore.png') }}" /></a>
                        </li>
                        <li>
                            <a href="#"><img src="{{ asset('front-end/images/app/AppStore.png') }}" /></a>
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
