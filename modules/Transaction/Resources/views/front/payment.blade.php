@extends('front-end.main')

@section('content')
    <section class="breadcramp">
        <div class="container">
            <ul class="d-flex">
                <li>
                    <a href="{{ route('front.index') }}">الرئسية</a>
                </li>
                <span>></span>
                &nbsp;
                <li>إتمام الدفع</li>
            </ul>
        </div>
    </section>

    <section class="payment">
        <div class="container">

            <div class="row">
                @csrf
                <div class="col-md-6">
                    <div class="right">
                        <h2 class="title">الخدمة</h2>
                        <div class="package-type d-flex">
                            <div class="name">
                                <h2>{{ __('admin.payment_service_types')[$transaction->service_type->value] . ' ' . $transaction->paid_package?->title }}
                                </h2>
                            </div>
                            <div class="price">
                                <p>{{ number_format($transaction->amount, 2) }} ر.س</p>
                            </div>
                        </div>

                        <div class="payment-method">
                            <h2>الدفع بواسطة</h2>
                            @foreach ($paymentMethods as $key => $paymentMethod)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method"
                                        onchange="changePaymentMethod({{ $paymentMethod['id'] }})" id="flexRadioDefault1"
                                        @if ($key == 0) checked @endif value="{{ $paymentMethod['id'] }}">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        <div class="parent d-flex">
                                            <div class="photo">
                                                <img src="{{ $paymentMethod['logo'] }}">
                                            </div>
                                            <div class="info">
                                                <p>
                                                    {{ $paymentMethod['name'] }}
                                                </p>

                                            </div>
                                        </div>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="left">
                        <div class="billing">
                            <h2>الفاتورة</h2>
                            <ul>
                                <li class="d-flex">
                                    <div class="title">
                                        <p>المجموع</p>
                                    </div>
                                    <div class="type">
                                        <p>{{ $transaction->subtotal_before_discount }} &nbsp; ر.س</p>
                                    </div>
                                </li>
                                <li class="d-flex discount">
                                    <div class="title">
                                        <p>الخصم</p>
                                    </div>
                                    <div class="type">
                                        <p>{{ $transaction->coupon_discount }} &nbsp; ر.س</p>
                                    </div>
                                </li>
                                <li class="d-flex">
                                    <div class="title">
                                        <p>ضريبة القيمة المضافة</p>
                                    </div>
                                    <div class="type">
                                        <p>{{ $transaction->vat }} &nbsp; ر.س</p>
                                    </div>
                                </li>
                                <li class="d-flex total">
                                    <div class="title">
                                        <p>الإجمالي</p>
                                    </div>
                                    <div class="type">
                                        <p>{{ $transaction->amount }} ر.س</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <button type="button" onclick="pay()" class="pay-now">إتمام الدفع</button>
                </div>
            </div>
            <form action="{{ route('front.transactions.pay', ['transactionID' => $transaction->uuid]) }}" id="paymentForm"
                method="post">
                @csrf
            </form>
        </div>
    </section>
@endsection
@push('custom-script')
    <script>
        let payForm = document.querySelector('#paymentForm');

        function pay() {
            payForm.submit();
        }
    </script>
@endpush
