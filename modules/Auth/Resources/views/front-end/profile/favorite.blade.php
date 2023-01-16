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
                            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-aqar-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-aqar" type="button" role="tab"
                                        aria-controls="pills-aqar" aria-selected="true" onclick="currentTab('ad')">
                                        العقارات
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-mzads-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-mzads" type="button" role="tab"
                                        aria-controls="pills-mzads" aria-selected="false" onclick="currentTab('auction')">
                                        المزادات
                                    </button>
                                </li>

                            </ul>
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-aqar" role="tabpanel"
                                    aria-labelledby="pills-aqar-tab">
                                    <div class="featured-aqars myaqrs">

                                    </div>
                                </div>
                                <div class="tab-pane fade" id="pills-mzads" role="tabpanel"
                                    aria-labelledby="pills-mzads-tab">
                                    <div class="allMzads mymzads">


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
    <script src="{{ asset('front-end/js/favorite.js') }}"></script>
    <script>
        let tab = 'ad';
        let currentPage = 1;
        const data = {
            ad: {
                currentPage: 1,
                container: document.querySelector('.myaqrs'),
            },
            auction: {
                currentPage: 1,
                container: document.querySelector('.mymzads'),
            }
        }
        const loadingStatus = {
            ad: true,
            auction: false,
        }
        const currentTab = (currentTab) => {
            tab = currentTab;
            getFavorite();
        }
        const getFavorite = () => {
            axios.get('/favorite', {
                params: {
                    type: tab,
                    page: data[tab].currentPage,
                }
            }).then((response) => {
                data[tab].container.innerHTML += response.data.data;
                if (tab == 'auction')
                    loadMazadCarousel();
                if (response.data.has_more)
                    data[tab].currentPage++;
            }).catch((error) => {
                console.log(error);
            });
        }
        getFavorite();
    </script>
@endpush
