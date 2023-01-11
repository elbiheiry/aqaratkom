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
                    <div class="col-md-4">
                        <a href="{{ route('front.auction.show',['auction'=>$auction->uuid]) }}">
                            <input type="hidden" value="{{ $auction->end_at }}" class="timer" />
                            <div class="single-mzad">
                                <div class="slider">
                                    <div class="owl-carousel owl-theme mzadSingle">
                                        @foreach ($auction->estate->media as $media)
                                            @if ($media->type == 'image')
                                                <div class="box">
                                                    <figure class="photo">
                                                        <img src="{{ $media->formatted_url }}">
                                                    </figure>
                                                </div>
                                            @else
                                                <div class="box">
                                                    <video controls>
                                                        <source src="{{ $media->formatted_url }}" type="video/mp4">
                                                    </video>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                                <div class="building">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="types">
                                                <p>{{ $auction->estate->category->name }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="types">
                                                <p>{{ $auction->estate->area }} متر</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="types">
                                                <p>{{ 'AUC' . str_pad($auction->id, 2, 0, STR_PAD_LEFT) }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="info">
                                    <p class="title">{{ $auction->estate->title }}</p>
                                    <p class="sub-title"> {{ $auction->estate->address }}</p>
                                </div>
                                <div class="some-details">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="finish">
                                                <p class="title">متبقي علي انتهاء المزاد</p>
                                                <ul class="d-flex">
                                                    <li>
                                                        <p class="number" id="days-{{ $loop->iteration }}">00</p>
                                                        <p class="date">يوم</p>
                                                    </li>
                                                    <li>
                                                        <p class="number" id="hours-{{ $loop->iteration }}">00</p>
                                                        <p class="date">ساعه</p>
                                                    </li>
                                                    <li>
                                                        <p class="number" id="minutes-{{ $loop->iteration }}">00</p>
                                                        <p class="date">دقيقه</p>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="title">اعلي مزايدة</p>
                                            <div class=" max">
                                                <p>
                                                    <span>{{ $auction->top_price }}</span>
                                                    ريال لكل م 2
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bottom d-flex">
                                    <div class="title">
                                        <p>إدارة المزاد من قبل منصات عقارتكم</p>
                                    </div>
                                    <div class="open">
                                        <p>{{ $auction->is_closed ? 'مغلق' : 'مفتوح' }}</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach

            </div>
            {{ $auctions->links() }}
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
    </script>
@endpush

@push('custom-style')
    <style>
        a,a:hover {
            color: #000;
        }
    </style>
@endpush
