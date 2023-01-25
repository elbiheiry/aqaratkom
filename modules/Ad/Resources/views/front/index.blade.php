@extends('front-end.main')
@section('content')
    <section class="topSelectSearch">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <select id="order" class="js-states form-control" onchange="changeOrder()">
                        <option></option>
                        <option value="0">الاحدث الى الاقدم</option>
                        <option value="1"> الاقدم الى الاحدث</option>
                        <option value="2">المساحة - الأكبر إلي الأصغر</option>
                        <option value="3">المساحة - الأصغر إلي الأكبر</option>
                        <option value="4">البناء - الأقدم إلي الأحدث</option>
                    </select>
                </div>
                <div class="col-md-4 offset-md-1">
                    <div class="detectCountry d-flex">
                        <div class="search">
                            <button><i class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                        <div class="country">
                            <select id="country" class="js-states" onchange="getNeighborhoods()">
                                <option></option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}">{{ $city->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="destination">
                            <select id="neighborhood" class="js-states" onchange="changeNeighborhood()">
                                <option></option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 offset-md-2">
                    <div class="showMap">
                        <a href="#">
                            <img src="{{ asset('front-end/images/icons/map.png') }}" />
                            عرض الخريطة
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="filteration">
        <div class="container">
            <div class="row">
                @include('ad::front.filter-sidebar')
                <div class="col-md-8 d-none" id="result-ads">
                    <div class="featured-aqars pagination">
                        <div class="box">
                            <div class="row">
                                @foreach ($ads as $ad)
                                    @include('ad::front.ad-component')
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-8 " id="map-ads">
                    <div id="map"></div>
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
            let url = `{{ route('front.aqar.index') }}?${convertArraysToSearch()}`;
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lodash.js/4.17.21/lodash.min.js"
        integrity="sha512-WFN04846sdKMIP5LKNphMaWzU7YpMyCU245etK3g/2ARYbPK9Ub18eG+ljU96qKRCWh+quCY7yefSmlkQw1ANQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    @include('ad::front.map-filter-scripts')
@endpush
