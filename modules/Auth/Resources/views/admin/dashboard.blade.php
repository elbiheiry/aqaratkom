@extends('admin.layout.main')

@section('content')
    <div class="col-span-12 2xl:col-span-9">
        <div class="grid grid-cols-12 gap-6">
            <!-- BEGIN: General Report -->
            <div class="col-span-12 mt-8">
                <div class="intro-y flex items-center h-10">
                    <h2 class="text-lg font-medium truncate mr-5">
                        {{ __('sidebar.users') }}
                    </h2>
                </div>
                <div class="grid grid-cols-12 gap-6 mt-5">

                    <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                        <a href="{{ route('dashboard.customer.index') }}" class="report-box zoom-in">
                            <div class="box p-5">
                                <div class="flex">
                                    <i data-feather="user" class="report-box__icon text-primary"></i>
                                </div>
                                <div class="text-3xl font-medium leading-8 mt-6">{{ $customers }}</div>
                                <div class="text-base text-slate-500 mt-1">{{ __('admin.customers') }}</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                        <a href="{{ route('dashboard.owner.index') }}" class="report-box zoom-in">
                            <div class="box p-5">
                                <div class="flex">
                                    <i data-feather="user" class="report-box__icon text-primary"></i>
                                </div>
                                <div class="text-3xl font-medium leading-8 mt-6">{{ $owners }}</div>
                                <div class="text-base text-slate-500 mt-1">{{ __('admin.users.owner') }}</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                        <a href="{{ route('dashboard.marketer.index') }}" class="report-box zoom-in">
                            <div class="box p-5">
                                <div class="flex">
                                    <i data-feather="user" class="report-box__icon text-primary"></i>
                                </div>
                                <div class="text-3xl font-medium leading-8 mt-6">{{ $marketers }}</div>
                                <div class="text-base text-slate-500 mt-1">{{ __('admin.marketers_count') }}</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                        <a href="{{ route('dashboard.company.index') }}" class="report-box zoom-in">
                            <div class="box p-5">
                                <div class="flex">
                                    <i data-feather="user" class="report-box__icon text-primary"></i>
                                </div>
                                <div class="text-3xl font-medium leading-8 mt-6">{{ $companies }}</div>
                                <div class="text-base text-slate-500 mt-1">{{ __('admin.companies_count') }}</div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="intro-y flex items-center h-10 mt-3">
                    <h2 class="text-lg font-medium truncate mr-5">
                        {{ __('sidebar.ads') }}
                    </h2>
                </div>
                <div class="grid grid-cols-12 gap-6 mt-5">
                    <div class="col-span-12 sm:col-span-6 xl:col-span-4 intro-y">
                        <div class="report-box zoom-in">
                            <div class="box p-5">
                                <div class="flex">
                                    <i data-feather="map-pin" class="report-box__icon text-primary"></i>
                                </div>
                                <div class="text-3xl font-medium leading-8 mt-6">{{ $licensedAdsCount }}</div>
                                <div class="text-base text-slate-500 mt-1">{{ __('admin.licensedAdsCount') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-12 sm:col-span-6 xl:col-span-4 intro-y">
                        <div class="report-box zoom-in">
                            <div class="box p-5">
                                <div class="flex">
                                    <i data-feather="map-pin" class="report-box__icon text-primary"></i>

                                </div>
                                <div class="text-3xl font-medium leading-8 mt-6">{{ $licensedRequestCount }}</div>
                                <div class="text-base text-slate-500 mt-1">{{ __('admin.licensedRequestCount') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-12 sm:col-span-6 xl:col-span-4 intro-y">
                        <div class="report-box zoom-in">
                            <div class="box p-5">
                                <div class="flex">
                                    <i data-feather="map-pin" class="report-box__icon text-primary"></i>
                                </div>
                                <div class="text-3xl font-medium leading-8 mt-6">{{ $AdMarketingCount }}</div>
                                <div class="text-base text-slate-500 mt-1">{{ __('admin.AdMarketingCount') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: General Report -->
            {{-- <!-- BEGIN: Sales Report -->
            <div class="col-span-12 lg:col-span-4 mt-8">
                <div class="intro-y flex items-center h-10">
                    <h2 class="text-lg font-medium truncate mr-5">
                        {{ __('admin.ads_latest') }}
                    </h2>
                </div>
                <div class="mt-5">
                    @foreach ($latestAds as $ad)
                        <div class="intro-y">
                            <div class="box px-4 py-4 mb-3 flex items-center zoom-in">
                                <div class="w-10 h-10 flex-none image-fit rounded-md overflow-hidden">
                                    <img alt="profile"
                                        src="{{ $ad?->owner?->formattedProfile ?? asset('default/profile.png') }}">
                                </div>
                                <div class="mr-4 ml-auto">
                                    <div class="font-medium">{{ $ad->estate->title }}</div>
                                    <div class="text-slate-500 text-xs mt-0.5">{{ $ad?->owner?->name ?? $ad->owner_name }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <a href="{{ route('dashboard.ad.index') }}"
                        class="intro-y w-full block text-center rounded-md py-4 border border-dotted border-slate-400 dark:border-darkmode-300 text-slate-500">{{ __('admin.view_more') }}</a>
                </div>
            </div>
            <!-- END: Sales Report --> --}}
            <!-- BEGIN: Weekly Top Seller -->
            {{-- <div class="col-span-12 sm:col-span-8 lg:col-span-4 mt-8">
                <div class="intro-y flex items-center h-10">
                    <h2 class="text-lg font-medium truncate mr-5">
                        {{ __('admin.ads_owners') }}
                    </h2>
                </div>
                <div class="intro-y box p-5 mt-5">
                    <canvas class="mt-3" id="ads-count" height="300"></canvas>
                    <div class="mt-8">
                        <div class="flex items-center">
                            <div class="w-2 h-2 bg-primary rounded-full mr-3"></div>
                            <span class="truncate">{{ __('admin.users.customers') }}</span> <span
                                class="font-medium xl:ml-auto">{{ round((($adsCountType['admin']['ads_count'] + $adsCountType['owner']['ads_count']) / $totalAds) * 100) }}%</span>
                        </div>
                        <div class="flex items-center mt-4">
                            <div class="w-2 h-2 bg-pending rounded-full mr-3"></div>
                            <span class="truncate">{{ __('admin.users.companies') }}</span> <span
                                class="font-medium xl:ml-auto">{{ round(($adsCountType['company']['ads_count'] / $totalAds) * 100) }}%</span>

                        </div>
                        <div class="flex items-center mt-4">
                            <div class="w-2 h-2 bg-warning rounded-full mr-3"></div>
                            <span class="truncate">{{ __('admin.users.marketers') }}</span> <span
                                class="font-medium xl:ml-auto">{{ round(($adsCountType['marketer']['ads_count'] / $totalAds) * 100) }}%</span>


                        </div>
                    </div>
                </div>
            </div> --}}
            <div class="col-span-12 sm:col-span-8 lg:col-span-4 mt-8">
                <div class="intro-y flex items-center h-10">
                    <h2 class="text-lg font-medium truncate mr-5">
                        {{ __('admin.ad_type.main') }}
                    </h2>
                </div>
                <div class="intro-y box p-5 mt-5">
                    <canvas class="mt-3" id="ad-type" height="300"></canvas>
                    <div class="mt-8">
                        <div class="flex items-center">
                            <div class="w-2 h-2 bg-primary rounded-full mr-3"></div>
                            <span class="truncate">{{ __('admin.ad_type.rent') }}</span> <span
                                class="font-medium xl:ml-auto">{{ round(($adTypeCount['rent']['ads_count'] / $adsCount) * 100) }}%</span>
                        </div>
                        <div class="flex items-center mt-4">
                            <div class="w-2 h-2 bg-pending rounded-full mr-3"></div>
                            <span class="truncate">{{ __('admin.ad_type.sell') }}</span> <span
                                class="font-medium xl:ml-auto">{{ round(($adTypeCount['sell']['ads_count'] / $adsCount) * 100) }}%</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-span-12 sm:col-span-8 lg:col-span-4 mt-8">
                <div class="intro-y flex items-center h-10">
                    <h2 class="text-lg font-medium truncate mr-5">
                        انواع اعلانات البيع
                    </h2>
                </div>
                <div class="intro-y box p-5 mt-5">
                    <canvas class="mt-3" id="ad-type-sell" height="300"></canvas>
                    <div class="mt-8">
                        @foreach ($categories as $category)
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-secondary rounded-full mr-3"></div>
                                <span class="truncate">{{ $category->name }}</span>
                                @isset($sellAds[$category->id])
                                    <span
                                        class="font-medium xl:ml-auto">{{ round(($sellAds[$category->id]['ads_count'] / $adTypeCount['sell']['ads_count']) * 100) }}%</span>
                                @else
                                    <span class="font-medium xl:ml-auto">0%</span>
                                @endisset

                            </div>
                        @endforeach


                    </div>
                </div>
            </div>
            <div class="col-span-12 sm:col-span-8 lg:col-span-4 mt-8">
                <div class="intro-y flex items-center h-10">
                    <h2 class="text-lg font-medium truncate mr-5">
                        انواع اعلانات الايجار
                    </h2>
                </div>
                <div class="intro-y box p-5 mt-5">
                    <canvas class="mt-3" id="ad-type-rent" height="300"></canvas>
                    <div class="mt-8">
                        @foreach ($categories as $category)
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-secondary rounded-full mr-3"></div>

                                <span class="truncate">{{ $category->name }}</span>
                                @isset($rentAds[$category->id])
                                    <span
                                        class="font-medium xl:ml-auto">{{ round(($rentAds[$category->id]['ads_count'] / $adTypeCount['rent']['ads_count']) * 100) }}%</span>
                                @else
                                    <span class="font-medium xl:ml-auto">0%</span>
                                @endisset

                            </div>
                        @endforeach


                    </div>
                </div>
            </div>
            <!-- END: Weekly Top Seller -->
            <!-- BEGIN: General Report -->
            <div class="col-span-12 mt-8">
                <div class="intro-y flex items-center h-10">
                    <h2 class="text-lg font-medium truncate mr-5">
                        {{ __('admin.profits') }}
                    </h2>
                </div>
                <div class="grid grid-cols-12 gap-6 mt-5">

                    <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                        <div class="report-box zoom-in">
                            <div class="box p-5">
                                <div class="flex">
                                    <i data-feather="user" class="report-box__icon text-primary"></i>
                                </div>
                                <div class="text-3xl font-medium leading-8 mt-6">{{ $NumberOfSubscribtions }}</div>
                                <div class="text-base text-slate-500 mt-1">{{ __('admin.NumberOfSubscribtions') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                        <div class="report-box zoom-in">
                            <div class="box p-5">
                                <div class="flex">
                                    <i data-feather="dollar-sign" class="report-box__icon text-primary"></i>
                                </div>
                                <div class="text-3xl font-medium leading-8 mt-6">{{ $profits }}</div>
                                <div class="text-base text-slate-500 mt-1">{{ __('admin.profits') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: General Report -->

        </div>
    </div>
@endsection

@push('scriptsStack')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.1.1/chart.min.js"
        integrity="sha512-MC1YbhseV2uYKljGJb7icPOjzF2k6mihfApPyPhEAo3NsLUW0bpgtL4xYWK1B+1OuSrUkfOTfhxrRKCz/Jp3rQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" type="module"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.1.1/chart.umd.js"
        integrity="sha512-+Aecf3QQcWkkA8IUdym4PDvIP/ikcKdp4NCDF8PM6qr9FtqwIFCS3JAcm2+GmPMZvnlsrGv1qavSnxL8v+o86w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" type="module"></script>
    <script>
        {{-- let ctx = $("#ads-count")[0].getContext("2d");
        let myPieChart = new Chart(ctx, {
            type: "pie",
            data: {
                labels: [
                    "شركات",
                    "مسوقين",
                    "عملاء",
                ],
                datasets: [{
                    data: [{{ $adsCountType['company']['ads_count'] }},
                        {{ $adsCountType['marketer']['ads_count'] }},
                        {{ $adsCountType['admin']['ads_count'] + $adsCountType['owner']['ads_count'] }}
                    ],
                    backgroundColor: [
                        "#F9802C",
                        "#FAD12B",
                        "#3452B6",
                    ],
                    hoverBackgroundColor: [
                        "#F9802C",
                        "#FAD12B",
                        "#3452B6",
                    ],
                    borderWidth: 5,
                    borderColor: "#FFFFFF",
                }, ],
            },
            options: {
                legend: {
                    display: false,
                },
            },
        }); --}}
        let ctx = $("#ad-type")[0].getContext("2d");
        let myPieChart = new Chart(ctx, {
            type: "doughnut",
            data: {
                labels: [
                    "ايجار",
                    "بيع",
                ],
                datasets: [{
                    data: [{{ $adTypeCount['rent']['ads_count'] }},
                        {{ $adTypeCount['sell']['ads_count'] }}
                    ],
                    backgroundColor: [
                        "#1E40AF",
                        "#F9802C",
                    ],
                    hoverBackgroundColor: [
                        "#1E40AF",
                        "#F9802C",
                    ],
                    borderWidth: 5,
                    borderColor: "#FFFFFF",
                }, ],
            },
            options: {
                legend: {
                    display: false,
                },
            },
        });
        ctx = $("#ad-type-sell")[0].getContext("2d");
        myPieChart = new Chart(ctx, {
            type: "doughnut",
            data: {
                labels: [
                    @foreach ($categories as $category)
                        "{{ $category->name }}",
                    @endforeach
                ],
                datasets: [{
                    data: [
                        @foreach ($categories as $category)
                            @if (isset($sellAds[$category->id]))

                                {{ $sellAds[$category->id]['ads_count'] }},
                            @else
                                0,
                            @endif
                        @endforeach
                    ],
                    backgroundColor: [
                        "#1E40AF",
                        "#F9802C",
                        "#FAD12B",
                        "#1E40AF",
                        "#F9802C",
                        "#FAD12B",
                        "#1E40AF",
                        "#F9802C",
                        "#FAD12B",
                    ],
                    hoverBackgroundColor: [
                        "#1E40AF",
                        "#F9802C",
                        "#FAD12B",
                        "#1E40AF",
                        "#F9802C",
                        "#FAD12B",
                        "#1E40AF",
                        "#F9802C",
                        "#FAD12B",
                    ],
                    borderWidth: 5,
                    borderColor: "#FFFFFF",
                }, ],
            },
            options: {
                legend: {
                    display: false,
                },
            },
        });
        ctx = $("#ad-type-rent")[0].getContext("2d");
        myPieChart = new Chart(ctx, {
            type: "doughnut",
            data: {
                labels: [
                    @foreach ($categories as $category)
                        "{{ $category->name }}",
                    @endforeach
                ],
                datasets: [{
                    data: [
                        @foreach ($categories as $category)
                            @if (isset($rentAds[$category->id]))

                                {{ $rentAds[$category->id]['ads_count'] }},
                            @else
                                0,
                            @endif
                        @endforeach
                    ],
                    backgroundColor: [
                        "#1E40AF",
                        "#F9802C",
                        "#FAD12B",
                        "#1E40AF",
                        "#F9802C",
                        "#FAD12B",
                        "#1E40AF",
                        "#F9802C",
                        "#FAD12B",
                    ],
                    hoverBackgroundColor: [
                        "#1E40AF",
                        "#F9802C",
                        "#FAD12B",
                        "#1E40AF",
                        "#F9802C",
                        "#FAD12B",
                        "#1E40AF",
                        "#F9802C",
                        "#FAD12B",
                    ],
                    borderWidth: 5,
                    borderColor: "#FFFFFF",
                }, ],
            },
            options: {
                legend: {
                    display: false,
                },
            },
        });
    </script>
@endpush
