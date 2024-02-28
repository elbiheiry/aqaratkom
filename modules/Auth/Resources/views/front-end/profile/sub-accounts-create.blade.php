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
                            <div class="addAccount">
                                <div class="row">
                                    <div class="col-md-6">
                                        <form method="post" action="{{ route('front.sub-account.store') }}" id="add-form">

                                            <div class="first">
                                                <div class="photo">
                                                    <img src="{{ asset('front-end/images/icons/user.svg') }}">
                                                </div>
                                                <label for="name-branch">اسم الفرع</label>
                                                <input class="form-control" placeholder="اكتب اسم الفرع هنا"
                                                    id="name-branch" name="name" type="text"
                                                    value="{{ old('name') }}">
                                                @error('name')
                                                    <span id="name-error"
                                                        class="error-message">{{ $errors->first('name') }}</span>
                                                @enderror

                                            </div>

                                            <div class="first">
                                                <div class="photo">
                                                    <img src="{{ asset('front-end/images/icons/Rectangle 920.png') }}">
                                                    <span>(+966)</span>
                                                </div>
                                                <label for="phone-number">رقم الجوال</label>
                                                <input class="form-control" placeholder="ادخل رقم جوالك هنا"
                                                    id="phone-number" name="phone" type="number"
                                                    value="{{ old('phone') }}">
                                                @error('name')
                                                    <span id="phone-error"
                                                        class="error-message">{{ $errors->first('phone') }}</span>
                                                @enderror
                                            </div>
                                            <div class="first">
                                                <div class="photo">
                                                    <img src="{{ asset('front-end/images/icons/Path 2777.svg') }}">
                                                </div>
                                                <label for="inputpass">كلمة المرور</label>
                                                <input type="password" placeholder="اكتب كلمة المرور هنا" id="inputpass"
                                                    name="password" class="form-control" />
                                                @error('password')
                                                    <span id="password-error"
                                                        class="error-message">{{ $errors->first('password') }}</span>
                                                @enderror
                                                <div class="showEl" onclick="myFunction()">
                                                    <img src="{{ asset('front-end/images/icons/eye-crossed.svg') }}">
                                                </div>
                                            </div>
                                            <div class="first">
                                                <div class="photo">
                                                    <img src="{{ asset('front-end/images/icons/Path 2777.svg') }}">
                                                </div>
                                                <label for="inputpass2">تأكيد كلمة المرور</label>
                                                <input type="password" placeholder="اعد كتابة كلمة المرور هنا"
                                                    id="inputpass2" name="password_confirmation" class="form-control" />
                                                <div class="showEl" onclick="myFunctionConfirm()">
                                                    <img src="{{ asset('front-end/images/icons/eye-crossed.svg') }}">
                                                </div>
                                            </div>
                                            @csrf
                                            @method('post')
                                            <div class="first">
                                                <button type="submit" class="submit-btn">إضافة
                                                    الحساب</button>
                                            </div>
                                        </form>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="modal fade" id="addingAccountCorrect" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header modal-header-marketing">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="modal-body modal-marcketing text-center">
                    <img src="{{ asset('front-end/images/correct (1).png') }}">
                    <h2>تم إضافة الحساب بنجاح</h2>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('custom-script')
    <script src="{{ asset('front-end/js/auction-multiple-timers.js') }}"></script>
    <script src="{{ asset('front-end/js/clipboard.js') }}"></script>
    <script>
        function myFunction() {
            let pass = document.getElementById("inputpass");
            if (pass.type === "password") {
                pass.type = "text";
            } else {
                pass.type = "password";
            }
        }

        function myFunctionConfirm() {
            let pass2 = document.getElementById("inputpass2");
            if (pass2.type === "password") {
                pass2.type = "text";
            } else {
                pass2.type = "password";
            }
        }

        function myFunction2() {
            let c = document.getElementById("confirmpass");
            if (c.type === "password") {
                c.type = "text";
            } else {
                c.type = "password";
            }
        }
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
