@extends('admin.layout.main')

@section('content')
    <div class="intro-y grid grid-cols-11 gap-5 mt-5"
        style="display: grid;grid-template-columns: repeat(11, minmax(0, 1fr));">
        <div class="col-span-12 lg:col-span-4 2xl:col-span-3">
            <div class="box p-5 rounded-md mt-5">
                <div class="flex items-center border-b border-slate-200/60 dark:border-darkmode-400 pb-5 mb-5">
                    <div class="font-medium text-base truncate">بيانات الطلب
                    </div>
                </div>
                <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                        class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg> رقم الطلب : <span
                        class="bg-success/20 text-success rounded px-2 ml-1">{{ $estateRequest->uuid }}</span>
                </div>
                <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                        class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg> تاريخ الطلب : <span
                        class="bg-success/20 text-success rounded px-2 ml-1">{{ \Carbon\Carbon::parse($estateRequest->created_at) }}</span>
                </div>

                <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                        class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg> حالة الطلب : <span
                        class="bg-success/20 text-success rounded px-2 ml-1">{{ $estateRequest->status == 'approved' ? 'مقبول' : 'قيد المعالجة' }}</span>
                </div>

                <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                        class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg> نوع الطلب : <span
                        class="bg-success/20 text-success rounded px-2 ml-1">{{ $estateRequest->is_paid_request == 1 ? 'عقد بوساطة' : 'عقد بدون وساطة' }}</span>
                </div>

                <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                        class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg> حالة الدفع : <span
                        class="bg-success/20 text-success rounded px-2 ml-1">{{ $estateRequest->payment_status == 'approved' ? 'مقبول' : 'قيد المعالجة' }}</span>
                </div>
            </div>

            <div class="box p-5 rounded-md mt-5">

                <div class="flex items-center border-b border-slate-200/60 dark:border-darkmode-400 pb-5 mb-5">
                    <div class="font-medium text-base truncate">تفاصيل الطلب</div>
                </div>

                <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                        class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg> الاسم : <span
                        class="bg-success/20 text-success rounded px-2 ml-1">{{ $estateRequest->full_name }}</span>
                </div>

                <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                        class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg> رقم الهوية : <span
                        class="bg-success/20 text-success rounded px-2 ml-1">{{ $estateRequest->nationality_id }}</span>
                </div>

                <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                        class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg> تاريخ الميلاد : <span
                        class="bg-success/20 text-success rounded px-2 ml-1">{{ \Carbon\Carbon::parse($estateRequest->birth_date)->format('d/m/Y') }}</span>
                </div>

                <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                        class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg> الوصف : <span
                        class="bg-success/20 text-success rounded px-2 ml-1">{{ $estateRequest->description }}</span>
                </div>
                <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                        class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg> هدف العقار : <span
                        class="bg-success/20 text-success rounded px-2 ml-1">{{ $estateRequest->type == 'rent' ? 'ايجار' : 'بيع' }}</span>
                </div>
                <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                        class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg> السعر : <span
                        class="bg-success/20 text-success rounded px-2 ml-1">{{ $estateRequest->price }}</span>
                </div>
                <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                        class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg> المساحة : <span
                        class="bg-success/20 text-success rounded px-2 ml-1">{{ $estateRequest->area }}</span>
                </div>
                <div class="flex items-center mt-3"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" icon-name="calendar" data-lucide="calendar"
                        class="lucide lucide-calendar w-4 h-4 text-slate-500 mr-2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg> المدينة : <span
                        class="bg-success/20 text-success rounded px-2 ml-1">{{ $estateRequest->city->name }}</span>
                </div>
            </div>


        </div>
    </div>
@endsection
