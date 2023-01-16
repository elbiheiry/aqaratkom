@extends('front-end.main')

@section('content')
    <!-- start of company-profile -->
    <section class="company-profile">
        <div class="container">
            <div class="parent d-flex">
                <figure class="photo">
                    <img src="{{ $company->user->formatted_profile }}">
                </figure>
                <div class="content">
                    <h2>{{ $company->user->name }}</h2>
                    <p>
                        {{ $company->description }}
                    </p>
                    <ul class="d-flex">
                        <li>
                            <a href="https://maps.google.com?q={{ $company->lat }},{{ $company->long }}" target="_blank">
                                <i class="fa-solid fa-location-dot"></i>
                                الموقع
                            </a>
                        </li>
                        <li>
                            <a href="tel:{{ $company->user->phone }}" target="_blank">
                                <i class="fa-solid fa-phone-volume"></i>
                                اتصل بنا
                            </a>
                        </li>
                        <li>
                            <a href=" https://wa.me/{{ \str_replace('+', '', $company->whatsapp_number) }}" target="_blank">
                                <i class="fa-brands fa-whatsapp"></i>
                                واتساب
                            </a>
                        </li>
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
                    <div class="featured-aqars pagination">
                        <div class="row">
                            @foreach ($ads as $ad)
                                @include('ad::front.ad-component')
                            @endforeach

                        </div>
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
            let url = `{{ route('front.companies.show', ['company' => $company->uuid]) }}?${convertArraysToSearch()}`;
            window.location.href = url;
        };
    </script>
    <script src="{{ asset('front-end/js/rSlider.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.2.2/axios.min.js"
        integrity="sha512-QTnb9BQkG4fBYIt9JGvYmxPpd6TBeKp6lsUrtiVQsrJ9sb33Bn9s0wMQO9qVBFbPX3xHRAsBHvXlcsrnJjExjg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('front-end/js/rangeSliderHelpers.js') }}"></script>
    <script src="{{ asset('front-end/js/rangeSliderFilter.js') }}"></script>
    <script src="{{ asset('front-end/js/adFilter.js') }}"></script>
@endpush
