@extends('front-end.main')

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
                    <span>{{ $auction->estate->title }}</span>
                </li>
            </ul>
        </div>
    </div>
    <!--end of breadcramp -->

    <!-- start section of mzad-details -->
    <section class="mzad-details">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="slider">
                        <div class="owl-carousel owl-theme" id="mzadPhotos">
                            @foreach ($auction->estate->media as $media)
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
                    <ul class="d-flex features">
                        <li>
                            <img src="{{ asset('front-end/images/icons/true.png') }}">
                            <span>معتمد</span>
                        </li>
                        <li>
                            <span>تمت المشاهدة</span>
                        </li>
                        <li>
                            <img src="{{ asset('front-end/images/icons/area.png') }}">
                            <span>{{ $auction->estate->category->name }}</span>
                        </li>
                        <li>
                            <img src="{{ asset('front-end/images/icons/area.png') }}">
                            <span>{{ $auction->estate->area }} متر</span>
                        </li>
                        <li>
                            <img src="{{ asset('front-end/images/icons/area.png') }}">
                            <span>{{ 'AUC' . str_pad($auction->id, 2, 0, STR_PAD_LEFT) }}</span>
                        </li>
                    </ul>
                    <div class="description">
                        <p class="title">{{ $auction->estate->title }}</p>
                        <p class="content">
                            {{ $auction->estate->address }}
                            <a href="#">عرض علي الخريطة
                                <i class="fa-solid fa-chevron-left"></i>
                            </a>
                        </p>
                        <p class="title">التفاصيل</p>
                        <p class="content">
                            {{ $auction->estate->description }}
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="d-flex actions">
                        <li>
                            <button>
                                <i class="fa-regular fa-heart"></i>
                                المفضلة
                            </button>
                        </li>
                        <li>
                            <button>
                                <i class="fa-solid fa-share"></i>
                                مشاركة
                            </button>
                        </li>
                        <li>
                            <button>
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                                إبلاع عن العقار
                            </button>
                        </li>
                    </ul>
                    <div class="mzadPeriod">
                        <div class="remain">
                            <p class="title">متبقي علي انتهاء المزاد</p>
                            <ul class="d-flex">
                                <li>
                                    <p class="number">10</p>
                                    <p class="date">يوم</p>
                                </li>
                                <li>
                                    <p class="number">112</p>
                                    <p class="date">ساعه</p>
                                </li>
                                <li>
                                    <p class="number">56</p>
                                    <p class="date">دقيقه</p>
                                </li>
                            </ul>
                        </div>
                        <div class="mzadAmount d-flex">
                            <div class="total">
                                <p class="title">اعلي مزايدة</p>
                                <p class="content">
                                    <span>{{ $auction->top_price }}</span>
                                    ريال / م 2
                                </p>
                            </div>
                            <div class="total">
                                <p class="title">السعر الإجمالي</p>
                                <p class="content">
                                    <span>{{ $auction->top_price * $auction->estate->area }}</span>
                                    ر.س
                                </p>
                            </div>
                        </div>
                        <div class="download">
                            <label for="file-upload" class="custom-file-upload">
                                <img src="{{ asset('front-end/images/icons/download (4).svg') }}">
                                <span>
                                    تحميل النشرة التسويقية للعقار
                                </span>
                            </label>
                            <input id="file-upload" type="file" />
                        </div>
                        <a href="#" class="Participation">المشاركة في المزاد</a>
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
                                        <span>{{ $auction->estate->area }}</span>
                                        متر
                                    </p>
                                </div>
                            </li>
                            @if ($auction->estate->bedroom)
                                <li class="d-flex">
                                    <div class="right">
                                        <p>عدد الغرف</p>
                                    </div>
                                    <div class="left">
                                        <p>
                                            <span>{{ $auction->estate->bedroom }}</span>
                                            غرف
                                        </p>
                                    </div>
                                </li>
                            @endif
                            @if ($auction->estate->age)
                                <li class="d-flex">
                                    <div class="right">
                                        <p> عمر العقار</p>
                                    </div>
                                    <div class="left">
                                        <p>
                                            <span>{{ $auction->estate->age }}</span>
                                            سنة
                                        </p>
                                    </div>
                                </li>
                            @endif
                            @foreach ($auction->estate->details as $detail)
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
            </div>
        </div>
    </section>
@endsection
