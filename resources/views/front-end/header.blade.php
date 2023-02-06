  <head>
      <meta charset="UTF-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <!--custom fremeworks -->
      <link rel="stylesheet" href="{{ asset('front-end/css/bootstrap.rtl.min.css') }}" />
      <link rel="stylesheet" href="{{ asset('front-end/css/all.min.css') }}" />
      <link rel="stylesheet" href="{{ asset('front-end/css/owl.carousel.min.css') }}" />
      <link rel="stylesheet" href="{{ asset('front-end/css/animate.min.css') }}" />
      <link rel="stylesheet" href="{{ asset('front-end/css/owl.theme.default.min.css') }}" />
      <!-- Select2 CSS -->
      <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
      <link rel="stylesheet" href="{{ asset('front-end/css/style.css') }}" />
      <link rel="stylesheet" href="{{ asset('front-end/css/responsive.css') }}" />
      <meta property="og:title" content="عقارتكم">
      <meta property="og:type" content="article" />
      <meta property="og:description" content="عقارتكم">
      <meta property="og:image" content="{{ asset('front-end/images/mzad.png') }}">
      <meta name="twitter:image:alt" content="عقارتكم">
      <meta property="og:site_name" content="عقارتكم">
      <meta property="og:url" content="{{ route('front.index') }}">
      <meta name="twitter:card" content="summary_large_image">
      <meta name="google-site-verification" content="IceeIJXakyVYfFvbxISFH-FjOh5416TsGvMDsobKo4A" />
      @stack('custom-head')
      <title>عقارتكم</title>
      @stack('custom-style')
  </head>
