<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @foreach ($seos as $setting)
        @if (str_starts_with($setting['key'], 'og:'))
            <meta property="{{ $setting['key'] }}" content="{{ $setting['value'] }}">
        @elseif (str_starts_with($setting['key'], 'twitter:'))
            <meta name="{{ $setting['key'] }}" content="{{ $setting['value'] }}">
        @endif
    @endforeach
    <meta property="og:image" content="{{ asset('front-end/images/mzad.png') }}">
    <meta property="og:url" content="{{ route('front.index') }}">
    <meta name="google-site-verification" content="IceeIJXakyVYfFvbxISFH-FjOh5416TsGvMDsobKo4A" />
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('favicons/apple-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('favicons/apple-icon-60x60.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('favicons/apple-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('favicons/apple-icon-76x76.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('favicons/apple-icon-114x114.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('favicons/apple-icon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('favicons/apple-icon-144x144.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('favicons/apple-icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicons/apple-icon-180x180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicons/android-icon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicons/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicons/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('favicons/manifest.json') }}">
    <meta name="msapplication-TileColor" content="#262F6A">
    <meta name="msapplication-TileImage" content="{{ asset('favicons/ms-icon-144x144.png') }}">
    <meta name="theme-color" content="#262F6A">
    <meta name="facebook-domain-verification" content="4jtjzxfp0yp7zjsnd3blgt7c7k6mu6" />
    <title>{{ $seos['title']['value'] }}</title>
</head>

<body>
    <script>
        function iOS() {
            return [
                    'iPad Simulator',
                    'iPhone Simulator',
                    'iPod Simulator',
                    'iPad',
                    'iPhone',
                    'iPod'
                ].includes(navigator.platform)
                // iPad on iOS 13 detection
                ||
                (navigator.userAgent.includes("Mac") && "ontouchend" in document)
        }

        function isAndroid() {
            var userAgent = navigator.userAgent.toLowerCase();
            return userAgent.indexOf("android") > -1;
        }
        if (isAndroid()) {
            window.location.href = "{{ $settings['app']['google_play']['value'] }}";
        }
        if (iOS()) {
            window.location.href = "{{ $settings['app']['app_store']['value'] }}";
        }
    </script>
</body>

</html>
