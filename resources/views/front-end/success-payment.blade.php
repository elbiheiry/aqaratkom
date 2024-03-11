@extends('front-end.main')
@section('content')
    <div class="container">
        <div class="row justify-content-center mt-4 mb-4 card-details text-center">
            <div class="col-6">
                <div class="card">

                    <div class="card-body">
                        <img src="{{ asset('front-end/images/success-payment.png') }}" />
                        <h3>تم الدفع بنجاح</h3>
                        <p>شكراً لك على دفعتك. نحن نقدر ثقتك بنا ونتطلع إلى خدمتك مجدداً في المستقبل</p>
                        <div class="row justify-content-between">
                            <div class="col-2">
                                <a class="home-link" href="{{ route('front.index') }}">الرئيسية</a>
                            </div>
                            <div class="col-4 text-end">
                                <a class="transactions-link" href="{{ route('front.transactions') }}">المعاملات المالية</a>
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

            .card-details .col-6 {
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
                width: 15rem;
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
