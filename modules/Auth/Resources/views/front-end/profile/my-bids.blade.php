@extends('front-end.main')

@section('content')
    <div class="breadcramp">
        <div class="container">
            <ul class="d-flex">
                <li>
                    <a href="{{ route('front.index') }}">الرئسية</a>
                </li>
                >
                <li>
                    <a href="#">الملف الشخصي</a>
                </li>
                >
                <li>
                    <span>إعلاناتي</span>
                </li>
            </ul>
        </div>
    </div>
    <!--end of breadcramp -->
    <!-- start of myProfile -->
    <section class="myProfile">
        <div class="container">
            <div class="row">
                @include('auth::front-end.profile/sidebar')
                <div class="col-md-8">
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-ads" role="tabpanel"
                            aria-labelledby="pills-ads-tab">

                            <div class="addAdsData">
                                <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="pills-review-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-review" type="button" role="tab"
                                            aria-controls="pills-review" aria-selected="true">
                                            قيد المراجعة
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-accept-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-accept" type="button" role="tab"
                                            aria-controls="pills-accept" aria-selected="false">
                                            المقبولة
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-refused-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-refused" type="button" role="tab"
                                            aria-controls="pills-refused" aria-selected="false">
                                            المرفوضه
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-closed-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-closed" type="button" role="tab"
                                            aria-controls="pills-closed" aria-selected="false">
                                            المغلقة
                                        </button>
                                    </li>
                                </ul>
                                <div class="tab-content" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-review" role="tabpanel"
                                        aria-labelledby="pills-review-tab">
                                        <div class="ads-filter">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-accept" role="tabpanel"
                                        aria-labelledby="pills-accept-tab">
                                        <div class="ads-filter">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-refused" role="tabpanel"
                                        aria-labelledby="pills-refused-tab">
                                        <div class="ads-filter">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-closed" role="tabpanel"
                                        aria-labelledby="pills-closed-tab">
                                        <div class="ads-filter">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a href="#">
                                                                    <img
                                                                        src="{{ asset('front-end/images/modern-living-room-style.png') }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a href="#">
                                                                        فيلا للبيع حي النرجس
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">النرجس ، شمال ، الرياض</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>فيلا</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>5 يوم</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>50000</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>350 متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>350 الف ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button>تحديث</button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-mzad" role="tabpanel" aria-labelledby="pills-mzad-tab">
                            ggggggggggggggg
                        </div>
                        <div class="tab-pane fade" id="pills-fav" role="tabpanel" aria-labelledby="pills-fav-tab">
                            ffffffffffffffffff
                        </div>
                        <div class="tab-pane fade" id="pills-data" role="tabpanel" aria-labelledby="pills-data-tab">
                            <div class="company-data">
                                <form method="" action="">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label for="name">اسم الشركة</label>
                                                <input type="text" value="شركة أل سعيدان العقارية" id="name"
                                                    name="" class="form-control">
                                            </div>
                                            <div class="first">
                                                <label for="segal">رقم السجل التجاري</label>
                                                <input type="text" value="5122223525" id="srgal" name=""
                                                    class="form-control">
                                            </div>
                                            <div class="first">
                                                <label for="whatsapp">رقم الواتس اب</label>
                                                <input type="text" value="5122223525" id="whatsapp" name=""
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <figure class="photo">
                                                <img src="{{ asset('front-end/images/compainies/arkan.png') }}">
                                            </figure>
                                        </div>
                                        <div class="col-md-12">
                                            <label>نبذه عن الشركة</label>
                                            <textarea class="form-control" rows="4"> هذا النص هو مثال لنص يمكن أن يستبدل في نفس المساحة، لقد تم توليد هذا النص من مولد النص العربى، حيث يمكنك أن تولد مثل هذا النص أو العديد من النصوص الأخرى إضافة إلى زيادة عدد الحروف التى يولدها التطبيق.
                                            </textarea>
                                        </div>
                                        <div class="col-md-12">
                                            <label>موقع الشركة علي خرائط جوجل</label>
                                            <iframe
                                                src="{{ asset('https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d927758.036855479!2d46.16301075970691!3d24.724997774065542!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2f03890d489399%3A0xba974d1c98e79fd5!2sRiyadh%20Saudi%20Arabia!5e0!3m2!1sen!2seg!4v1672204812298!5m2!1sen!2se') }}g"
                                                width="100%" height="250" style="border:0;" allowfullscreen=""
                                                loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                        </div>
                                    </div>
                                    <input type="submit" value="حفظ">
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-update" role="tabpanel" aria-labelledby="pills-update-tab">
                            <div class="editPersonalData register">
                                <h2>تعديل بيانات الملف الشخصي</h2>
                                <form action="">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label for="fullname">الاسم الكامل</label>
                                                <input type="text" value="محمد أحمد" id="fullname" name="fullname"
                                                    class="form-control" />
                                                <i class="fa-regular fa-user"></i>
                                            </div>
                                            <div class="first">
                                                <label for="email">البريد الإلكتروني</label>
                                                <input type="email" value="mohamed@gmail.com" id="email"
                                                    name="email" class="form-control" />
                                                <i class="fa-regular fa-envelope"></i>

                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="company-subscripe">
                                                <div class="form-group upload-block">

                                                    <div class="upload-images">
                                                        <p>تغيير الصوره</p>
                                                        <div class="form-upload">
                                                            <div class="preview preview-user img-wrapper">


                                                            </div>
                                                            <div class="file-upload-wrapper">
                                                                <input type="file" name="file"
                                                                    class="file-upload-native" accept="image/*" required>
                                                                <input type="text" disabled="" placeholder=""
                                                                    class="file-upload-text">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="submit" value="حفظ">
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-pass" role="tabpanel" aria-labelledby="pills-pass-tab">
                            <div class="editPersonalData register">
                                <h2>تغير كلمة المرور</h2>
                                <form action="">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label for="inputpass">كلمة المرور</label>
                                                <input type="password" value="***********" id="inputpass" name="pass"
                                                    class="form-control" />
                                                <i class="fa-solid fa-lock"></i>
                                                <div class="showEl" onclick="myFunction()">
                                                    <i class="fa-regular fa-eye-slash"></i>
                                                </div>
                                            </div>
                                            <div class="first">
                                                <label for="confirmpass">تأكيد كلمة المرور</label>
                                                <input type="password" value="***********" id="confirmpass"
                                                    name="confirm" class="form-control" />
                                                <i class="fa-solid fa-lock"></i>
                                                <div class="showEl" onclick="myFunction2()">
                                                    <i class="fa-regular fa-eye-slash"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="submit" value="حفظ" style="margin-top: 50px;">
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-phone" role="tabpanel" aria-labelledby="pills-phone-tab">
                            <div class="editPersonalData register">
                                <h2>تغير رقم الجوال</h2>
                                <form action="">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label for="phone">رقم الجوال</label>
                                                <input type="tel" value="521365478" id="phone" name="phone"
                                                    class="form-control" />
                                                <i class="fa-solid fa-phone-volume"></i>
                                                <p class="country">
                                                    +966
                                                    <img src="{{ asset('front-end/images/flag.png" ') }}/>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="submit"
                                                        value="حفظ" style="margin-top: 50px;">
                                </form>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>

    </section>
@endsection
