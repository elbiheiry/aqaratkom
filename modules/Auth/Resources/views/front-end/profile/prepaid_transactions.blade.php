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
                    <a href="{{ route('front.profile.ads') }}">الملف الشخصي</a>
                </li>
                >
                <li>
                    <span>فواتير مسحقة الدفع</span>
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
                    <div class="tab-pane fade active show" id="pills-fininceTransactiontab" role="tabpanel"
                        aria-labelledby="pills-fininceTransactiontab">

                        <div class="addAdsData">
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-all" role="tabpanel"
                                    aria-labelledby="pills-all-tab">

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
    <script src="{{ asset('front-end/js/clipboard.js') }}"></script>
    <script>
        let tab = 'all';
        let currentPage = 1;
        const btnLoadMore =
            `<div class="d-flex justify-content-center load-container"><button class="load-btn" onclick="getAds()">اظهر
                المزيد</button></div>`
        // pending,approved,cancelled,closed
        const data = {
            all: {
                currentPage: 1,
                container: document.querySelector('#pills-all'),
                hasMorePages: false,

            }

        }
        const currentTab = (currentTab) => {
            tab = currentTab;
            if (!data[currentTab].container.childElementCount)
                getAds();
        }
        const removeLoaderButton = () => {
            if (data[tab].container.querySelector('.load-container'))
                data[tab].container.querySelector('.load-container').remove();
        }
        const getAds = () => {
            removeLoaderButton();
            axios.get('{{ route('front.prepaid-transactions.ajax') }}', {
                params: {
                    page: data[tab].currentPage,
                }
            }).then((response) => {
                console.log(response);
                data[tab].container.innerHTML += response.data.data;
                data[tab].hasMorePages = response.data.has_more;

                if (response.data.has_more) {
                    data[tab].currentPage++;
                    data[tab].container.innerHTML += btnLoadMore;
                } else {
                    removeLoaderButton();
                }

            }).catch((error) => {
                console.log(error);
            });
        }

        getAds();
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

        .skeleton-card .title,
        .skeleton-card .sub-title {
            height: 25px;
        }

        .skeleton-card img {
            border: 0.5px solid #989898;
            border-radius: 10px;
            width: 170px;
            height: 160px;
        }
    </style>
@endpush
