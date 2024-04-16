@extends('front-end.main')
@section('content')
    <div class="container">
        <div class="row justify-content-center mt-5 mb-5 text-center card-details">
            <div class="col-12 col-lg-6">
                <div class="card">

                    <div class="card-body">
                        <img src="{{ asset('front-end/images/failed-payment.svg') }}" />
                        <h3>فشل الدفع</h3>
                        <p>
                            للأسف، لم تتم عملية الدفع بنجاح. قد يكون ذلك بسبب مشكلة في بيانات الدفع التي أدخلتها أو مشكلة
                            لدى مزود الدفع. يرجى المحاولة مرة أخرى أو استخدام طريقة دفع أخرى. </p>
                        <p>
                            لو استمرت المشكلة، الرجاء
                            التواصل معنا على الرقم الموحد
                            <a class="home-link"
                                href="tel:{{ $settings['contact-us']['phone']['value'] }}">{{ $settings['contact-us']['phone']['value'] }}</a>

                        </p>
                        <div class="row justify-content-between mt-5 mb-4">
                            <div class="col-2" style="text-align: start">
                                <a class="home-link" href="{{ route('front.index') }}">الرئيسية</a>
                            </div>
                            <div class="col-4 text-end">
                                <a class="transactions-link" href="{{ route('front.transactions') }}">اعد المحاولة</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @push('custom-style')
        <style>
            .home-link {
                color: #262F6A;
            }

            .transactions-link {
                color: #FF881B
            }

            .home-link,
            .transactions-link {
                text-decoration: underline;
            }

            .card-details>div {
                background-color: #00000012;
                padding: 1rem 1.5rem;
                border-radius: 1.4rem;
            }

            .card {
                background-color: transparent !important;
                border: none;
            }

            .card-details img {
                margin-bottom: 2rem;
                width: 4rem;
            }

            .card-details h3 {
                margin-bottom: 1.4rem;
            }

            .card-details p {
                margin-bottom: 1.5rem !important;
                color: #494949;
                width: 90%;
                margin: 0 auto;
            }
        </style>
    @endpush
