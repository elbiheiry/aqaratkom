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
                        <div class="addAdsData">

                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-aqar" role="tabpanel"
                                    aria-labelledby="pills-aqar-tab">
                                    <div class="featured-aqars">
                                        <div class="row">
                                            @foreach ($ads as $ad)
                                                <div class="col-md-6" data-sal-duration="700" data-sal="slide-up"
                                                    id="#favorite-{{ $ad->uuid }}">
                                                    <div class="feat">

                                                        <div class="photo">
                                                            @if ($ad->is_licensed)
                                                                <a
                                                                    href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}">
                                                                    <img src="{{ asset($ad->estate->images->first()->url) }}"
                                                                        class="photo" />
                                                                </a>
                                                            @else
                                                                <a href="javascript:;" data-bs-toggle="modal"
                                                                    data-bs-target="#not-licensed-ad-modal">
                                                                    <img src="{{ asset($ad->estate->images->first()->url) }}"
                                                                        class="photo" />
                                                                </a>
                                                            @endif

                                                        </div>
                                                        <div class="info">
                                                            <div class="content">

                                                                <p class="title">
                                                                    @if ($ad->is_licensed)
                                                                        <a
                                                                            href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}">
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
                                                            <div class="d-flex"
                                                                style="padding:5px 15px; justify-content:space-between">

                                                                <div class="amount">
                                                                    <span><img
                                                                            src="{{ asset('front-end/images/menu (3).png') }}">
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
                                                        <div class="d-flex"
                                                            style="padding:0px 15px; justify-content:space-between">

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
                                                            <a href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}"
                                                                class="watch-details">
                                                                مشاهدة تفاصيل الإعلان
                                                                <i class="fa-solid fa-arrow-left"></i>
                                                            </a>
                                                        @else
                                                            <a href="javascript:;" data-bs-toggle="modal"
                                                                data-bs-target="#not-licensed-ad-modal"
                                                                class="watch-details">
                                                                مشاهدة تفاصيل الإعلان
                                                                <i class="fa-solid fa-arrow-left"></i>
                                                            </a>
                                                        @endif
                                                        <button class="heart"
                                                            onclick="toggleFavoriteIn('{{ $ad->uuid }}','ad')">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
@endsection


@push('custom-script')
    <script>
        function toggleFavoriteIn(id, type, loadData = false) {
            let parent = null;
            if (event.target.childElementCount > 1) {
                parent = event.target;
            } else {
                parent = event.target.parentElement.parentElement;
            }
            if (parent.dataset.favorite == undefined) parent = parent.parentElement;

            if (parent.dataset.favorite == "1") {
                parent.dataset.favorite = "0";
                parent.children.unfavorite.classList.add("d-none");
                parent.children.favorite.classList.remove("d-none");
            } else if (parent.dataset.favorite == "0") {
                parent.dataset.favorite = "1";
                parent.children.unfavorite.classList.remove("d-none");
                parent.children.favorite.classList.add("d-none");
            }
            axios.post(`/favorite`, {
                id,
                type
            }).then(() => {
                swal("تم  بنجاح", "تم التفضيل /ازالة من المفضلة", "success").then(() => {
                    window.location.reload();
                });
            });

        }
    </script>
@endpush

@push('custom-style')
    <style>
        .skeleton-card {
            width: calc((100% / 2) - 16px);
            margin: 8px;
            border-radius: 3px;

            border-radius: 15px;
        }

        .skeleton-card,
        .skeleton-photo,
        .skeleton-detial {
            transition: all 200ms ease-in-out;
            position: relative;
            background-color: #eaeaea;
            overflow: hidden;
            display: block;
        }

        .skeleton-card .feat {
            margin-bottom: 0px;
        }

        .skeleton-photo {
            height: 180px;
            width: 100%;
        }

        .skeleton-detial {
            height: 35px;
            width: 100%;
        }

        .info a.skeleton-detial:last-of-type {
            height: 70px;
        }
    </style>
@endpush
