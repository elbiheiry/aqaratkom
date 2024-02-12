@extends('admin.layout.main')

@section('content')
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
            <a href="{{ route('dashboard.package_bills.print', ['transaction' => $transaction->uuid]) }}" target="_blank"
                class="btn btn-primary shadow-md mr-2">طباعة الفاتورة</a>
        </div>
        <!-- BEGIN: Data List -->

    </div>
    <div class="intro-y box px-5 pt-5 mt-5">
        <div class="flex flex-col lg:flex-row border-b border-slate-200/60 dark:border-darkmode-400 pb-5 -mx-5">
            <div class="flex flex-1 px-5 items-center justify-center lg:justify-start">
                <div class="w-20 h-20 sm:w-24 sm:h-24 flex-none lg:w-32 lg:h-32 image-fit relative">
                    <img class="rounded-full" src="{{ $transaction?->user?->formattedProfile }}">
                </div>
                <div class="ml-5">
                    <div class="w-24 sm:w-40 truncate sm:whitespace-normal font-medium text-lg">
                        {{ $transaction?->user?->name }}
                    </div>
                    <div class="text-slate-500">{{ $transaction?->user?->email }}</div>
                    <div class="text-slate-500"># {{ $transaction?->user?->id }}</div>
                </div>
            </div>
            <div
                class="mt-6 lg:mt-0 flex-1 px-5 border-l border-r border-slate-200/60 dark:border-darkmode-400 border-t lg:border-t-0 pt-5 lg:pt-0">
                {{-- <div class="font-medium text-center lg:text-left lg:mt-3">بيانات التواصل</div> --}}
                <div class="flex flex-col justify-center items-center lg:items-start mt-4">
                    <div class="truncate sm:whitespace-normal flex items-center">
                        {{ $transaction?->user?->email }} <i data-feather="mail" class="w-4 h-4 mr-2"></i>
                    </div>
                    <div class="truncate sm:whitespace-normal flex items-center mt-3">
                        {{ $transaction?->user?->phone }} <i data-feather="phone" class="w-4 h-4 mr-2"></i>
                    </div>
                    @if ($transaction?->user?->nationality_id)
                        <div class="truncate sm:whitespace-normal flex items-center mt-3">
                            {{ $transaction?->user?->nationality_id }} <i data-feather="credit-card"
                                class="w-4 h-4 mr-2"></i>
                        </div>
                    @endif

                </div>
            </div>

            <div
                class="mt-6 lg:mt-0 flex-1 px-5 border-l border-r border-slate-200/60 dark:border-darkmode-400 border-t lg:border-t-0 pt-5 lg:pt-0">
                {{-- <div class="font-medium text-center lg:text-left lg:mt-3">بيانات التواصل</div> --}}
                <div class="flex flex-col justify-center items-center lg:items-start mt-4">
                    <div class="truncate sm:whitespace-normal flex items-center">
                        {{ $transaction?->user?->created_at->format('d/m/Y h:i') }} <i data-feather="calendar"
                            class="w-4 h-4 mr-2"></i>
                    </div>
                    <div class="truncate sm:whitespace-normal flex items-center mt-3">
                        {{ $transaction?->user?->is_authorized ? __('admin.is_authorized') : __('admin.not_authorized') }}
                        <i data-feather="{{ $transaction?->user?->is_authorized ? 'user-check' : 'user-x' }}"
                            class="w-4 h-4 mr-2"></i>
                    </div>
                    <div class="truncate sm:whitespace-normal flex items-center mt-3">
                        {{ __('admin.block_status')[$transaction?->user?->is_blocked] }}
                        <i data-feather="{{ $transaction?->user?->is_blocked ? 'user-x' : 'user-check' }}"
                            class="w-4 h-4 mr-2"></i>
                    </div>
                    <div class="truncate sm:whitespace-normal flex items-center mt-3">

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="flex ">
        <div class="col-md-6" style="width: 50%; float: left;">
            <div class="intro-y mt-5 mr-2">
                <div class="col-span-12 lg:col-span-4 2xl:col-span-3">
                    <div class="box p-5 rounded-md mt-5">
                        <div class="flex items-center border-b border-slate-200/60 dark:border-darkmode-400 pb-5 mb-5">
                            <div class="font-medium text-base truncate">تفاصيل الطلب
                            </div>
                        </div>
                        <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                                class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg> رقم المعاملة: <span class="rounded px-2 ml-1">{{ $transaction->transaction_id }}</span>
                        </div>
                        @if ($transaction->service_type == \Modules\Transaction\Enums\PaymentTypeEnum::Subscription)
                            <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" icon-name="calendar"
                                    data-lucide="calendar" class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg> إسم المستخدم : <span
                                    class="rounded px-2 ml-1">{{ $transaction->customer_name }}</span>
                            </div>
                        @endif
                        <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" icon-name="calendar"
                                data-lucide="calendar" class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg> التاريخ : <span
                                class="rounded px-2 ml-1">{{ $transaction->created_at->diffForHumans() }}</span>
                        </div>
                        @if ($transaction->service_type == \Modules\Transaction\Enums\PaymentTypeEnum::Subscription)
                            <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" icon-name="calendar"
                                    data-lucide="calendar" class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2">
                                    </rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg> تاريخ إنتهاء الباقة: <span
                                    class="rounded px-2 ml-1">{{ $transaction?->user?->activeSubscription()->end_at }}</span>
                            </div>
                        @endif
                        <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" icon-name="calendar"
                                data-lucide="calendar" class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg> وسيلة الدفع : <span class="rounded px-2 ml-1">
                                {{-- {{ $transaction->getPaymentType()['name'] ?? '' }} --}}
                            </span>
                        </div>
                        @if ($transaction->service_type != \Modules\Transaction\Enums\PaymentTypeEnum::Subscription)
                            <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" icon-name="calendar"
                                    data-lucide="calendar" class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2">
                                    </rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg> تفاصيل الطلب: <span class="rounded px-2 ml-1">
                                    {{ __('admin.service_types')[$transaction->service_type->value] }}
                                </span>
                            </div>
                            <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" icon-name="calendar"
                                    data-lucide="calendar" class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2">
                                    </rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg> مبلغ الخدمة: <span class="rounded px-2 ml-1">
                                    {{ $transaction->amount }}
                                </span>
                            </div>
                        @endif
                        @if ($transaction->service_type == \Modules\Transaction\Enums\PaymentTypeEnum::Subscription)
                            <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" icon-name="calendar"
                                    data-lucide="calendar" class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2">
                                    </rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg> تفاصيل الطلب: <span class="rounded px-2 ml-1">
                                    شراء {{ $transaction?->user?->activeSubscription()->package_name }}
                                </span>
                            </div>
                            <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" icon-name="calendar"
                                    data-lucide="calendar" class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2">
                                    </rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg> مبلغ الباقة: <span class="rounded px-2 ml-1">
                                    {{ $transaction->amount }}
                                </span>
                            </div>
                        @endif
                        <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" icon-name="calendar"
                                data-lucide="calendar" class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg> الخصم: <span class="rounded px-2 ml-1">
                                {{ $transaction->coupon_discount }}
                            </span>
                        </div>
                        <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" icon-name="calendar"
                                data-lucide="calendar" class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg> ضريبة القيمة المضافة: <span class="rounded px-2 ml-1">
                                {{ $transaction->vat }}
                            </span>
                        </div>
                        <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" icon-name="calendar"
                                data-lucide="calendar" class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg> ملخص الطلب: <span class="rounded px-2 ml-1">
                                {{ $transaction->subtotal_after_discount }}
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        @if ($transaction->service_type == \Modules\Transaction\Enums\PaymentTypeEnum::Subscription)
            <div class="col-md-6" style="width: 50%; float: left;">
                <div class="intro-y mt-5 mr-2">
                    <div class="col-span-12 lg:col-span-4 2xl:col-span-3">

                        <div class="box p-5 rounded-md mt-5">
                            <div class="flex items-center border-b border-slate-200/60 dark:border-darkmode-400 pb-5 mb-5">
                                <div class="font-medium text-base truncate">تفاصيل الباقة
                                </div>
                            </div>
                            <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" icon-name="calendar"
                                    data-lucide="calendar" class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2">
                                    </rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg><span class="rounded px-2 ml-1">
                                    {{ $transaction?->user?->activeSubscription()->package_name }}
                                </span>
                                <a target="_blank" class="btn btn-primary shadow-md mr-2"
                                    href="{{ route('dashboard.package.edit', ['package' => $transaction?->user?->activeSubscription()->package->id]) }}">
                                    تعديل الباقة</a>
                            </div>
                        </div>
                        @php
                            $features = $transaction?->user?->activeSubscription()->features;
                        @endphp
                        <div class="box p-5 rounded-md mt-5">
                            <div class="flex items-center border-b border-slate-200/60 dark:border-darkmode-400 pb-5 mb-5">
                                <div class="font-medium text-base truncate">تمييز الإعلان
                                </div>
                            </div>
                            @foreach ($features as $feature)
                                @if ($feature->feature_type == \Modules\Package\Enums\PackageFeatureTypeEnum::AdFeature)
                                    <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                                            class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                            <rect x="3" y="4" width="18" height="18" rx="2"
                                                ry="2">
                                            </rect>
                                            <line x1="16" y1="2" x2="16" y2="6">
                                            </line>
                                            <line x1="8" y1="2" x2="8" y2="6">
                                            </line>
                                            <line x1="3" y1="10" x2="21" y2="10">
                                            </line>
                                        </svg>
                                        عدد : <span
                                            class="rounded px-2 ml-1">{{ $feature->feature_value['count'] }}</span>
                                    </div>
                                    <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                                            class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                            <rect x="3" y="4" width="18" height="18" rx="2"
                                                ry="2">
                                            </rect>
                                            <line x1="16" y1="2" x2="16" y2="6">
                                            </line>
                                            <line x1="8" y1="2" x2="8" y2="6">
                                            </line>
                                            <line x1="3" y1="10" x2="21" y2="10">
                                            </line>
                                        </svg>
                                        أيام : <span
                                            class="rounded px-2 ml-1">{{ $feature->feature_value['days'] }}</span>
                                    </div>
                                    <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                                            class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                            <rect x="3" y="4" width="18" height="18" rx="2"
                                                ry="2">
                                            </rect>
                                            <line x1="16" y1="2" x2="16" y2="6">
                                            </line>
                                            <line x1="8" y1="2" x2="8" y2="6">
                                            </line>
                                            <line x1="3" y1="10" x2="21" y2="10">
                                            </line>
                                        </svg>
                                        عدد إستخدامات : <span class="rounded px-2 ml-1">{{ $feature->start_count }}</span>
                                    </div>
                                    <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                                            class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                            <rect x="3" y="4" width="18" height="18" rx="2"
                                                ry="2">
                                            </rect>
                                            <line x1="16" y1="2" x2="16" y2="6">
                                            </line>
                                            <line x1="8" y1="2" x2="8" y2="6">
                                            </line>
                                            <line x1="3" y1="10" x2="21" y2="10">
                                            </line>
                                        </svg>
                                        عدد المرات المتبقية : <span
                                            class="rounded px-2 ml-1">{{ $feature->remaining_count }}</span>
                                    </div>
                                @endif
                            @endforeach

                        </div>
                        <div class="box p-5 rounded-md mt-5">
                            <div class="flex items-center border-b border-slate-200/60 dark:border-darkmode-400 pb-5 mb-5">
                                <div class="font-medium text-base truncate">طلبات الترخيص
                                </div>
                            </div>

                            @foreach ($features as $feature)
                                @if ($feature->feature_type == \Modules\Package\Enums\PackageFeatureTypeEnum::AdRequest)
                                    <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                                            class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                            <rect x="3" y="4" width="18" height="18" rx="2"
                                                ry="2">
                                            </rect>
                                            <line x1="16" y1="2" x2="16" y2="6">
                                            </line>
                                            <line x1="8" y1="2" x2="8" y2="6">
                                            </line>
                                            <line x1="3" y1="10" x2="21" y2="10">
                                            </line>
                                        </svg>
                                        العدد : <span
                                            class="rounded px-2 ml-1">{{ $feature->feature_value['count'] }}</span>
                                    </div>
                                    <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                                            class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                            <rect x="3" y="4" width="18" height="18" rx="2"
                                                ry="2">
                                            </rect>
                                            <line x1="16" y1="2" x2="16" y2="6">
                                            </line>
                                            <line x1="8" y1="2" x2="8" y2="6">
                                            </line>
                                            <line x1="3" y1="10" x2="21" y2="10">
                                            </line>
                                        </svg>
                                        عدد إستخدامات : <span class="rounded px-2 ml-1">{{ $feature->start_count }}</span>
                                    </div>
                                    <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                                            class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                            <rect x="3" y="4" width="18" height="18" rx="2"
                                                ry="2">
                                            </rect>
                                            <line x1="16" y1="2" x2="16" y2="6">
                                            </line>
                                            <line x1="8" y1="2" x2="8" y2="6">
                                            </line>
                                            <line x1="3" y1="10" x2="21" y2="10">
                                            </line>
                                        </svg>
                                        عدد المرات المتبقية : <span
                                            class="rounded px-2 ml-1">{{ $feature->remaining_count }}</span>
                                    </div>
                                @endif
                            @endforeach

                        </div>
                        <div class="box p-5 rounded-md mt-5">
                            <div class="flex items-center border-b border-slate-200/60 dark:border-darkmode-400 pb-5 mb-5">
                                <div class="font-medium text-base truncate">الإعلانات العادية
                                </div>
                            </div>

                            @foreach ($features as $feature)
                                @if ($feature->feature_type == \Modules\Package\Enums\PackageFeatureTypeEnum::NormalAds)
                                    <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                                            class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                            <rect x="3" y="4" width="18" height="18" rx="2"
                                                ry="2">
                                            </rect>
                                            <line x1="16" y1="2" x2="16" y2="6">
                                            </line>
                                            <line x1="8" y1="2" x2="8" y2="6">
                                            </line>
                                            <line x1="3" y1="10" x2="21" y2="10">
                                            </line>
                                        </svg>
                                        العدد : <span
                                            class="rounded px-2 ml-1">{{ $feature->feature_value['count'] }}</span>
                                    </div>
                                    <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                                            class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                            <rect x="3" y="4" width="18" height="18" rx="2"
                                                ry="2">
                                            </rect>
                                            <line x1="16" y1="2" x2="16" y2="6">
                                            </line>
                                            <line x1="8" y1="2" x2="8" y2="6">
                                            </line>
                                            <line x1="3" y1="10" x2="21" y2="10">
                                            </line>
                                        </svg>
                                        عدد إستخدامات : <span class="rounded px-2 ml-1">{{ $feature->start_count }}</span>
                                    </div>
                                    <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                                            class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                            <rect x="3" y="4" width="18" height="18" rx="2"
                                                ry="2">
                                            </rect>
                                            <line x1="16" y1="2" x2="16" y2="6">
                                            </line>
                                            <line x1="8" y1="2" x2="8" y2="6">
                                            </line>
                                            <line x1="3" y1="10" x2="21" y2="10">
                                            </line>
                                        </svg>
                                        عدد المرات المتبقية : <span
                                            class="rounded px-2 ml-1">{{ $feature->remaining_count }}</span>
                                    </div>
                                @endif
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="col-md-6" style="width: 50%; float: left;">
                <div class="intro-y mt-5 mr-2">
                    @php
                        $ad = \Modules\Ad\Entities\Ad::where('id', $transaction->transactionable_id)->first();
                    @endphp
                    <div class="col-span-12 lg:col-span-4 2xl:col-span-3">

                        <div class="box p-5 rounded-md mt-5">
                            <div class="flex items-center border-b border-slate-200/60 dark:border-darkmode-400 pb-5 mb-5">
                                <div class="font-medium text-base truncate">عرض الطلب
                                </div>
                            </div>
                            <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" icon-name="calendar"
                                    data-lucide="calendar" class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2">
                                    </rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg><a href="{{ route('dashboard.ad.show', ['ad' => $ad->uuid]) }}"><span
                                        class="rounded px-2 ml-1">
                                        {{ $ad->estate->title }}
                                    </span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
