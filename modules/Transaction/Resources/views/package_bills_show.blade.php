@extends('admin.layout.main')
@push('stylesStack')
@endpush

@section('content')
    <!-- BEGIN: Invoice -->
    <div class="intro-y box overflow-hidden mt-5">
        <div class="border-b border-slate-200/60 dark:border-darkmode-400 text-center sm:text-left">
            <div class="px-5 py-10 sm:px-20 sm:py-20 text-right">
                <div class="text-primary font-semibold text-3xl">فاتورة</div>
                <div class="mt-2"> رقم <span class="font-medium">#{{$transaction->transaction_id}}</span> </div>
                <div class="mt-1">{{$transaction->created_at->format('Y-m-d')}}</div>
            </div>
            <div class="flex flex-col lg:flex-row px-5 sm:px-20 pt-10 pb-10 sm:pb-20">
                <div>
                    <div class="text-base text-slate-500">تفاصيل العميل</div>
                    <div class="text-lg font-medium text-primary mt-2">{{ $transaction->customer_name }}</div>
                    <div class="mt-1">{{ $transaction->customer_phone }}</div>
                </div>
                <div class="lg:text-left mt-10 lg:mt-0 lg:mr-auto">
                    <div class="text-base text-slate-500">تم الدفع لصالح</div>
                    <div class="text-lg font-medium text-primary mt-2">عقاراتكم</div>
                </div>
            </div>
        </div>
        <div class="px-5 sm:px-16 py-10 sm:py-20">
            <div class="overflow-x-auto">
                <table class="table" style="text-align: right !important;">
                    <thead>
                    <tr>
                        <th class="border-b-2 dark:border-darkmode-400 whitespace-nowrap">الباقة</th>
                        <th class="border-b-2 dark:border-darkmode-400 text-right whitespace-nowrap">السعر</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td class="border-b dark:border-darkmode-400">
                            <div class="font-medium whitespace-nowrap">{{$transaction->paidPackage->title??''}}</div>
                            <div class="text-slate-500 text-sm mt-0.5 whitespace-nowrap">{{$transaction->paidPackage?->months.' شهور'}}</div>
                        </td>
                        <td class="text-right border-b dark:border-darkmode-400 w-32 font-medium">{{ $transaction->amount }}</td>
                    </tr>

                    </tbody>
                </table>
            </div>
        </div>
        <div class="px-5 sm:px-20 pb-10 sm:pb-20 flex flex-col-reverse sm:flex-row">
{{--            <div class="text-center sm:text-left mt-10 sm:mt-0">--}}
{{--                <div class="text-base text-slate-500">Bank Transfer</div>--}}
{{--                <div class="text-lg text-primary font-medium mt-2">Elon Musk</div>--}}
{{--                <div class="mt-1">Bank Account : 098347234832</div>--}}
{{--                <div class="mt-1">Code : LFT133243</div>--}}
{{--            </div>--}}
            <div class="text-center sm:text-right sm:mr-auto">
                <div class="text-base text-slate-500">الاجمالى</div>
                <div class="text-xl text-primary font-medium mt-2">{{ $transaction->amount }}</div>
                <div class="mt-1">شامل الضريبة</div>
            </div>
        </div>
    </div>
    <!-- END: Invoice -->
@endsection

@section('script')

@endsection


