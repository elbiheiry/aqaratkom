@extends('front-end.main')
@push('custom-style')
    <style>
        /* .form-check:has(>.form-check-input:checked) {
                            border-right: 10px solid var(--secondary-color);
                        } */
        .form-check {
            border-right: 10px solid var(--secondary-color);
        }

        .subscripe-link {
            color: var(--secondary-color);
        }
    </style>
@endpush
@section('content')
    <section class="breadcramp">
        <div class="container">
            <ul class="d-flex">
                <li>
                    <a href="{{ route('front.index') }}">الرئسية</a>
                </li>
                <span>></span>
                &nbsp;
                <span>></span>
                &nbsp;
                <li>تمييز الاعلان</li>
            </ul>
        </div>
    </section>

    <section class="addSteps">
        <div class="container">
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <form action="{{ route('front.user.ad.show-feature-form') }}">
                        @csrf
                        <input type="hidden" name="ad" value="{{ $ad->uuid }}" id="feature_ad_id" />
                        @foreach ($packages as $key => $package)
                            <div class="form-check">
                                <input class="form-check-input" style="margin-top:0 !important;" type="radio"
                                    @if ($key == 0) checked @endif name="package" id="flexRadioDefault1"
                                    value="{{ $package->id }}">
                                <label class="form-check-label" for="flexRadioDefault1" style="width: 92%;">
                                    <div class="parent d-flex justify-content-between">
                                        <div class="title">
                                            <h2 style="font-size:1.4rem">{{ $package->title }}</h2>
                                        </div>
                                        <div class="price" style="color:var(--secondary-color)">
                                            <p>{{ $package->price }} ر.س</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        @endforeach
                        <p class="words text-center">
                            للإشتراك في باقات عقاراتكم المميزة
                            <a href="{{ route('front.profile.packages') }}" class="subscripe-link">إضغط هنا</a>
                        </p>
                        <button type="submit">إتمام الدفع</button>

                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('custom-script')
    <script>
        $('.form-check').on('click', function() {
            $(this).children()[0].click();
        });
    </script>
@endpush
