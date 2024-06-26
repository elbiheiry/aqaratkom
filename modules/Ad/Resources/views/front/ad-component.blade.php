<div class="col-md-6">
    <div class="feat">
        <div class="photo">
            <a href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}">
                <img src="{{ asset($ad->estate->media->first()->url) }}">
            </a>
        </div>
        <div class="info">
            <div class="content">
                <p class="title">
                    <a href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}"> {{ $ad->estate->title }}</a>
                </p>
                <p class="sub-title">{{ $ad->estate->address }}</p>
            </div>
            <div class="d-flex" style="padding: 5px 15px; justify-content: space-between">
                <div class="amount">
                    <span><img src="{{ asset('front-end/images/menu (3).png') }}">
                        {{ $ad->estate->category->name }}
                    </span>
                </div>

                <div class="amount">
                    <span><img src="{{ asset('front-end/images/Group 539.png') }}">
                        {{ $ad->formattedAcceptedDate }}
                    </span>
                </div>
                <div class="amount">
                    <span>
                        <img src="{{ asset('front-end/images/Group 44464.svg') }}">
                        {{ $ad->estate->area }} متر
                    </span>
                </div>
            </div>
        </div>
        <div class="d-flex" style="padding: 0px 15px; justify-content: space-between">
            @if ($ad->is_licensed)
                <div class="verify">
                    <span>مرخص</span>
                </div>
            @else
                <div class="verify unactive">
                    <span>غير مرخص</span>
                </div>
            @endif
            <div class="verify price">
                <p>{{ \number_format($ad->price) }} ريال</p>
            </div>
        </div>
        <a href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}" class="watch-details">
            مشاهدة تفاصيل الإعلان
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        @if ($ad->is_featured)
            <div class="featured-ad">إعلان مميز</div>
        @endif

    </div>

</div>
