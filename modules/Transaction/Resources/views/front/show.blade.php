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
                    <span>المعاملات المالية</span>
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

                            <div class="Financial-transactions">
                                <div class="parent d-flex">
                                    <div class="titleTransaction">
                                        <h2>الخدمة</h2>
                                    </div>
                                    <div class="titleTransaction">
                                        <h2>{{ __('admin.payment_service_types')[$transaction->service_type->value] . ' ' . $transaction->paid_package?->title }}
                                        </h2>
                                    </div>
                                </div>
                                <div class="parent d-flex">
                                    <div class="titleTransaction">
                                        <h2>التاريخ</h2>
                                    </div>
                                    <div class="titleTransaction">
                                        <h2>{{ \Carbon\Carbon::parse($transaction->created_at)->format('d/m/Y') }}</h2>
                                    </div>
                                </div>
                                <div class="parent d-flex">
                                    <div class="titleTransaction">
                                        <h2>الوقت</h2>
                                    </div>
                                    <div class="titleTransaction">
                                        <h2>{{ \Carbon\Carbon::parse($transaction->created_at)->format('g:i A') }}</h2>
                                    </div>
                                </div>
                                <div class="parent d-flex">
                                    <div class="titleTransaction">
                                        <h2>رقم الفاتورة</h2>
                                    </div>
                                    <div class="titleTransaction">
                                        <h2>{{ $transaction->id }}</h2>
                                    </div>
                                </div>
                                <div class="parent d-flex">
                                    <div class="titleTransaction">
                                        <h2>رقم العملية</h2>
                                    </div>
                                    <div class="titleTransaction">
                                        <h2>{{ $transaction->transaction_id }}</h2>
                                    </div>
                                </div>

                            </div>
                            <div class="Financial-transactions">
                                <div class="parent d-flex">
                                    <div class="titleTransaction">
                                        <h2>الحالة</h2>
                                    </div>
                                    <div class="type {{ $transaction->status == 'approved' ? '' : 'refused' }}">
                                        <p>
                                            @if ($transaction->status == 'approved')
                                                عملية مقبولة
                                            @elseif($transaction->status == 'pending')
                                                تحت المعالجة
                                            @else
                                                عملية مرفوضة
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="parent d-flex">
                                    <div class="titleTransaction">
                                        <h2>مدفوع بواسطة</h2>
                                    </div>
                                    <div class="titleTransaction">
                                        <span>{{ __('admin.my_fatoorah_payment_methods')[$transaction->payment_method]['name'] }}</span>
                                        <img width="50"
                                            src="{{ __('admin.my_fatoorah_payment_methods')[$transaction->payment_method]['logo'] }}">

                                    </div>
                                </div>


                            </div>
                            <div class="Financial-transactions">
                                <div class="parent d-flex">
                                    <div class="titleTransaction">
                                        <h2>المجموع</h2>
                                    </div>
                                    <div class="titleTransaction">
                                        <h2>
                                            {{ number_format($transaction->subtotal_before_discount) }} ر.س
                                        </h2>
                                    </div>
                                </div>
                                <div class="parent d-flex">
                                    <div class="titleTransaction">
                                        <h2>الخصم</h2>
                                    </div>
                                    <div class="titleTransaction discount">
                                        <h2>
                                            -{{ $transaction->coupon_discount }} ر.س
                                        </h2>
                                    </div>
                                </div>
                                <div class="parent d-flex">
                                    <div class="titleTransaction">
                                        <h2>ضريبة القيمة المضافة</h2>
                                    </div>
                                    <div class="titleTransaction">
                                        <h2>
                                            {{ $transaction->vat }} ر.س
                                        </h2>
                                    </div>
                                </div>



                            </div>
                            <div class="Financial-transactions">
                                <div class="parent d-flex">
                                    <div class="titleTransaction">
                                        <h2>الإجمالي</h2>
                                    </div>
                                    <div class="titleTransaction">
                                        <h2>
                                            {{ number_format($transaction->amount, 2) }} ر.س
                                        </h2>
                                    </div>
                                </div>
                            </div>

                            <div class="download-billing d-flex">

                                <div class="titleTransaction">
                                    <a href="{{ route('front.transactions.print', ['transactionID' => $transaction->uuid]) }}"
                                        target="_blank">طباعة الفاتورة</a>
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

            },
            approved: {
                currentPage: 1,
                container: document.querySelector('#pills-accepting'),
                hasMorePages: false,

            },
            pending: {
                currentPage: 1,
                container: document.querySelector('#pills-refused'),
                hasMorePages: false,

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
            axios.get('{{ route('front.transactions') }}', {
                params: {
                    status: tab,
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
