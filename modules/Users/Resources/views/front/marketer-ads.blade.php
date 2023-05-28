@extends('front-end.main')

@section('content')
    <!-- start of company-profile -->
    <section class="company-profile">
        <div class="container">
            <div class="parent d-flex">
                <figure class="photo">
                    <img src="{{ $marketer->formattedProfile }}">
                </figure>
                <div class="content">
                    <h2>{{ $marketer->name }}</h2>

                    <ul class="d-flex">
                        <li>
                            <a href="tel:{{ $marketer->phone }}" target="_blank">
                                <i class="fa-solid fa-phone-volume"></i>
                                اتصل بنا
                            </a>
                        </li>
                        @if ($marketer->marketerProfile->whatsapp_number)
                            <li>
                                <a href=" https://wa.me/{{ \str_replace('+', '', $marketer->marketerProfile->whatsapp_number) }}"
                                    target="_blank">
                                    <i class="fa-brands fa-whatsapp"></i>
                                    واتساب
                                </a>
                            </li>
                        @else
                            <li>
                                <a href=" https://wa.me/{{ \str_replace('+', '', $marketer->phone) }}" target="_blank">
                                    <i class="fa-brands fa-whatsapp"></i>
                                    واتساب
                                </a>
                            </li>
                        @endif

                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- end of company-profile  -->


    <section class="filteration">
        <div class="container">
            <div class="row">
                @include('ad::front.filter-sidebar')
                <div class="col-md-8">
                    <div class="featured-aqars pagination" id="result-ads">
                        <div class="row" style="width:100%">
                            {{-- @foreach ($ads as $ad)
                                @include('ad::front.ad-component')
                            @endforeach --}}

                        </div>
                        <div class="d-flex justify-content-center d-none" id="loadMoreBtn"><button class="load-btn"
                                onclick="getAds()">اظهر المزيد</button></div>
                    </div>
                </div>
            </div>
    </section>
@endsection

@push('custom-style')
    <link rel="stylesheet" href="{{ asset('front-end/css/rSlider.min.css') }}">
@endpush

@push('custom-script')
    <script>
        const search = () => {
            let url = `{{ route('front.marketer.show', ['marketer' => $marketer->uuid]) }}?${convertArraysToSearch()}`;
            window.location.href = url;
        };
    </script>
    <script src="{{ asset('front-end/js/rSlider.min.js') }}"></script>

    @include('ad::front.ads-builder')

    <script src="{{ asset('front-end/js/rangeSliderHelpers.js') }}"></script>
    <script src="{{ asset('front-end/js/rangeSliderFilter.js') }}"></script>
    <script src="{{ asset('front-end/js/adFilter.js') }}"></script>
    @include('ad::front.map-filter-scripts')
    <script>
        getAds(false);
    </script>
@endpush
