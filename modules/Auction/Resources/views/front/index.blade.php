@extends('front-end.main')

@section('content')
    <section class="upFilter">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="search">
                        <select id="city_select" class="js-states" style="width: 100% !important;">
                            <option></option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}">{{ $city->name }}</option>
                            @endforeach
                        </select>
                        <button>بحث</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="d-flex">
                        <li
                            class="{{ (!request()->has('closed') ? 'active' : request()->get('closed') == 0) ? 'active' : '' }}">
                            <a href="javascript:;" onclick="updateStatus(0)">جميع المزادات</a>
                        </li>
                        <li class="{{ request()->get('closed') == 1 ? 'active' : '' }}">
                            <a href="javascript:;" onclick="updateStatus(1)">سابق</a>
                        </li>
                    </ul>
                </div>
                <div class="col-md-2 offset-md-2">
                    <a class="list">قائمة المزادات</a>
                </div>
            </div>

        </div>
    </section>

    <section class="allMzads">
        <div class="container">
            <div class="row">
                @foreach ($auctions as $auction)
                    @include('auction::front.auction-component')
                @endforeach

            </div>
            {{ $auctions->links('pagination::bootstrap-5') }}
        </div>
    </section>
@endsection

@push('custom-script')
    <script>
        const citySelect = document.getElementById('city_select');
        let cityId = 1;
        citySelect.onchange = (event) => {
            cityId = event.target.value;
            updateQuery('city', cityId);
        }

        function updateQuery(key, value) {
            const searchParams = new URLSearchParams(window.location.search);
            searchParams.set(key, value);
            window.location.search = searchParams.toString();
        }

        function updateStatus(status) {
            updateQuery('closed', status);
        }

        function loadTimers() {
            let timers = document.querySelectorAll('.timer');
            let arr = [];
            timers.forEach((timer, index) => {
                arr[index] = setInterval(function() {

                    var now = new Date().getTime();
                    var timeleft = new Date(timer.value) - now;
                    // Calculating the days, hours, minutes and seconds left
                    var days = Math.floor(timeleft / (1000 * 60 * 60 * 24));
                    var hours = Math.floor((timeleft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    var minutes = Math.floor((timeleft % (1000 * 60 * 60)) / (1000 * 60));

                    // Result is output to the specific element
                    document.getElementById(`days-${index+1}`).innerHTML = days
                    document.getElementById(`hours-${index+1}`).innerHTML = hours
                    document.getElementById(`minutes-${index+1}`).innerHTML = minutes

                    // Display the message when countdown is over
                    if (timeleft < 0) {
                        clearInterval(arr[index]);
                        document.getElementById(`days-${index+1}`).innerHTML = "00"
                        document.getElementById(`hours-${index+1}`).innerHTML = "00"
                        document.getElementById(`minutes-${index+1}`).innerHTML = "00"
                    }
                }, 1000);
            })
        }
        loadTimers();
        document.querySelectorAll('.page-link').forEach((link) => {
            link.href = "javascript:;";
            console.log(link.innerText);
        });
        const loadData = (page = 1) => {

        }
    </script>
@endpush

@push('custom-style')
    <style>
        a,
        a:hover {
            color: #000;
        }
    </style>
@endpush
