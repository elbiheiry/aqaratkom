@foreach ($ads as $ad)
    @include('ad::front.license-ads.ad-component')
@endforeach

@include('partials.not-licensed-ads');
