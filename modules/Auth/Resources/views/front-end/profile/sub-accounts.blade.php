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
                    <span>الحسابات الفرعية</span>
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
                        <div class="tab-pane fade show active" id="pills-accounts" role="tabpanel"
                            aria-labelledby="pills-accounts-tab">
                            <div class="accountBranch">
                                @if (auth()->user()->companyBranches)
                                    @foreach (auth()->user()->companyBranches as $branch)
                                        <div class="parent d-flex">
                                            <div class="account-titles">
                                                <h2>{{ $branch->name }}</h2>
                                                <P>
                                                    <img src="{{ asset('front-end/images/icons/address-book.svg') }}">
                                                    <span>{{ $branch->phone }}</span>
                                                </P>
                                            </div>
                                            <div class="account-links">
                                                <a href="{{ route('front.sub-account.edit', ['user' => $branch->uuid]) }}">
                                                    <img src="{{ asset('front-end/images/icons/user-pen.svg') }}">
                                                    تعديل
                                                </a>
                                                <a href=""
                                                    data-url="{{ route('front.sub-account.destroy', ['user' => $branch->uuid]) }}"
                                                    data-bs-toggle="modal" data-bs-target="#canceling" class="delete-btn">
                                                    <img src="{{ asset('front-end/images/icons/trash (1).svg') }}">
                                                    حذف
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="no-package text-center">
                                        <img src="{{ asset('front-end/images/Usability testing-rafiki.svg') }}">
                                        <h2>لايوجد حسابات فرعية مرتبطة بحسابك أضف حساب جديد الأن</h2>
                                    </div>
                                @endif
                                @if (auth()->user()->activeSubscription())
                                    <a href="{{ route('front.sub-account.create') }}" class="add-account-link">
                                        <img src="{{ asset('front-end/images/add.svg') }}">
                                        <span> إضافة حساب</span>
                                    </a>
                                @else
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#highlight"
                                        class="add-account-link">
                                        <img src="{{ asset('front-end/images/add.svg') }}">
                                        <span> إضافة حساب</span>
                                    </a>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="modal fade" id="canceling" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header modal-header-marketing">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <form class="modal-body modal-marcketing text-center" id="delete-form" method="post">
                    @csrf
                    @method('delete')
                    <img src="{{ asset('front-end/images/Group 44697.svg') }}">
                    <h2>حذف الحساب</h2>
                    <p>هل تريد حذف الحساب الفرعي؟</p>
                    <div class="action-pages">
                        <ul class="d-flex">
                            <li><button type="button" data-bs-dismiss="modal">إلغاء</button></li>
                            <li><button type="submit" style="background-color: #F44336;">تأكيد</button></li>
                        </ul>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="highlight" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header modal-header-marketing header-highlight">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="modal-body modal-marcketing modal-hightlight">
                    <img src="{{ asset('front-end/images/logo.png') }}" width="150">
                    <h2>عقاراتكم</h2>
                    <p>الرجاء الإشتراك في أحد الباقات</p>
                    <p class="words">
                        للإشتراك في باقات عقاراتكم المميزة
                        <a href="{{ route('front.profile.packages') }}">إضغط هنا</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('custom-script')
    <script src="{{ asset('front-end/js/auction-multiple-timers.js') }}"></script>
    <script src="{{ asset('front-end/js/clipboard.js') }}"></script>
    <script>
        $('.delete-btn').on('click', function() {
            var url = $(this).data('url');
            console.log(url)
            $('#delete-form').attr('action', url);
        })
        let tab = 'pending';
        let currentPage = 1;
        const btnLoadMore =
            `<div class="d-flex justify-content-center load-container"><button class="load-btn" onclick="getAds()">اظهر المزيد</button></div>`
        //    pending,approved,cancelled,closed
        const data = {
            pending: {
                currentPage: 1,
                container: document.querySelector('#pending-ads .row'),
                hasMorePages: false,
                skeletonLoader: document.querySelector('#pending-ads .skeleton-loader'),
            },
            approved: {
                currentPage: 1,
                container: document.querySelector('#approved-ads .row'),
                hasMorePages: false,
                skeletonLoader: document.querySelector('#approved-ads .skeleton-loader'),
            },
            cancelled: {
                currentPage: 1,
                container: document.querySelector('#cancelled-ads .row'),
                hasMorePages: false,
                skeletonLoader: document.querySelector('#cancelled-ads .skeleton-loader'),
            },
            closed: {
                currentPage: 1,
                container: document.querySelector('#closed-ads .row'),
                hasMorePages: false,
                skeletonLoader: document.querySelector('#closed-ads .skeleton-loader'),
            },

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
            data[tab].skeletonLoader.style.display = 'flex';
            axios.get('/user/bids-ajax', {
                params: {
                    status: tab,
                    page: data[tab].currentPage,
                }
            }).then((response) => {
                data[tab].container.innerHTML += response.data.data;
                data[tab].hasMorePages = response.data.has_more;
                data[tab].skeletonLoader.style.display = 'none';
                if (response.data.has_more) {
                    data[tab].currentPage++;
                    data[tab].container.innerHTML += btnLoadMore;
                } else {
                    removeLoaderButton();
                }
                loadTimers();
            }).catch((error) => {
                console.log(error);
            });
        }



        const resetAds = () => {
            data[tab].currentPage = 1;
            data[tab].container.innerHTML = '';
            data[tab].container.hasMorePages = false;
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
