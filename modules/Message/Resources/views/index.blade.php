@extends('admin.layout.main')
@section('content')
    <div class="grid grid-cols-12 gap-12 mt-5">
        <div class="intro-y box p-5 col-span-12 lg:col-span-12">
            <h2>إرسال رسالة لمجموعة أرقام في ملف excel</h2>
        </div>
        <div class="intro-y box p-5 col-span-12 lg:col-span-12">
            <!-- BEGIN: Validation Form -->
            @if (count($errors->getMessages()) > 0)
                <div class="alert alert-danger" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif
            <form id="admin-form" action="{{ route('dashboard.messages-send_message_to_file_users') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="input-form ">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        ملف excel
                        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                    </label>
                    <input id="validation-form-1" type="file" name="excel_file" class="form-control" required>
                    @error('excel_file')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('excel_file') }}</div>
                    @enderror
                </div>
                <div class="input-form ">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        الرسالة
                        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                    </label>
                    <input id="validation-form-1" type="text" name="message" class="form-control" required>
                    @error('message')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('message') }}</div>
                    @enderror
                </div>
                <div class="input-form">
                    <button class="btn btn-primary mt-5">
                        {{ __('admin.add', ['attribute' => '']) }}
                    </button>
                </div>
            </form> <!-- END: Validation Form -->
        </div>
    </div>
    <div class="grid grid-cols-12 gap-12 mt-5">
        <div class="intro-y box p-5 col-span-12 lg:col-span-12">
            <h2>إرسال رسالة لرقم غير مسجل</h2>
        </div>
        <div class="intro-y box p-5 col-span-12 lg:col-span-12">
            <!-- BEGIN: Validation Form -->
            <form id="admin-form" action="{{ route('dashboard.messages-send_message_to_user') }}" method="POST">
                @csrf
                <div class="input-form ">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        رقم الهاتف
                        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                    </label>
                    <input id="validation-form-1" type="text" name="phone" class="form-control" required>
                    @error('phone')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('phone') }}</div>
                    @enderror
                </div>
                <div class="input-form ">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        الرسالة
                        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                    </label>
                    <input id="validation-form-1" type="text" name="message" class="form-control" required>
                    @error('message')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('message') }}</div>
                    @enderror
                </div>
                <div class="input-form">
                    <button class="btn btn-primary mt-5">
                        {{ __('admin.add', ['attribute' => '']) }}
                    </button>
                </div>
            </form> <!-- END: Validation Form -->
        </div>
    </div>
    <div class="grid grid-cols-12 gap-12 mt-5">
        <div class="intro-y box p-5 col-span-12 lg:col-span-12">
            <h2>إرسال رسالة إلي مجموعة</h2>
        </div>
        <div class="intro-y box p-5 col-span-12 lg:col-span-12">
            <!-- BEGIN: Validation Form -->
            <form id="admin-form" action="{{ route('dashboard.messages-message.store') }}" method="POST">
                @csrf
                <div class="input-form ">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        {{ __('validation.attributes.name') }}
                        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                    </label>
                    <input id="validation-form-1" type="text" name="name" class="form-control" required>
                    @error('name')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('name') }}</div>
                    @enderror
                </div>
                <div class="input-form mt-3">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        القالب
                    </label>
                    <select class="form-control " name="template_id">
                        <option>إختر القالب</option>
                        @foreach ($templates as $template)
                            <option value="{{ $template->id }}">{{ $template->name }}</option>
                        @endforeach
                    </select>
                    @error('template_id')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('template_id') }}</div>
                    @enderror
                </div>
                <div class="input-form mt-3">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        المجموعات
                    </label>
                    <select class="tom-select full-width type-input" placeholder="إختر المجموعات" name="groups[]"
                        multiple="multiple">
                        @foreach ($groups as $group)
                            <option value="{{ $group->id }}">{{ $group->name }}</option>
                        @endforeach
                    </select>
                    @error('groups')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('groups') }}</div>
                    @enderror
                </div>
                <div class="input-form">
                    <button class="btn btn-primary mt-5">
                        {{ __('admin.add', ['attribute' => '']) }}
                    </button>
                </div>
            </form> <!-- END: Validation Form -->
        </div>
        <!-- BEGIN: Failed Notification Content -->
        <div id="failed-notification-content" class="toastify-content hidden flex"> <i class="text-danger"
                data-feather="x-circle"></i>
            <div class="ml-4 mr-4">
                <div class="font-medium">{{ __('messages.something_happened') }}</div>
            </div>
        </div> <!-- END: Failed Notification Content -->
    </div>
    <div class="grid grid-cols-12 gap-6 mt-5">
        <!-- BEGIN: Data List -->
        <div class="intro-y box col-span-12 overflow-auto ">
            <table class="table table-report -mt-2">
                <thead>
                    <tr>
                        <th class="text-center whitespace-nowrap">{{ __('validation.attributes.id') }}</th>
                        <th class="text-center whitespace-nowrap">تاريخ الإرسال</th>
                        <th class="text-center whitespace-nowrap">العنوان</th>
                        <th class="text-center whitespace-nowrap">إسم المجموعة</th>
                        <th class="text-center whitespace-nowrap">إسم القالب</th>
                        <th class="text-center whitespace-nowrap">عدد المستخدمين</th>
                        <th class="text-center whitespace-nowrap">حالة الإرسال</th>
                        {{-- <th class="text-center whitespace-nowrap">{{ __('admin.status') }}</th> --}}
                        <th class="text-center whitespace-nowrap">{{ __('admin.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @foreach ($messages as $index => $message)
                        <tr class="intro-x">

                            <td class="w-40">
                                {{ $index + 1 }}
                            </td>
                            <td class="w-40">
                                {{ $message->created_at->format('d-m-Y h:i') }}
                            </td>
                            <td class="w-40">
                                {{ $message->name }}
                            </td>

                            <td class="w-40">
                                {{ $message->selectedGroups()['groups'] }}
                            </td>
                            <td class="w-40">
                                {{ $message->template->name }}
                            </td>
                            <td class="w-40">
                                {{ $message->selectedGroups()['users'] }}
                            </td>
                            <td class="w-40">
                                تم الإرسال
                            </td>
                            <td class="table-report__action w-56">
                                <div class="flex justify-start items-center">
                                    <a class="btn btn-danger items-center mr-3 deleteBtn" href="javascript:;"
                                        data-id="{{ $message->id }}" data-tw-toggle="modal"
                                        data-tw-target="#delete-confirmation-modal"
                                        title="{{ __('admin.delete', ['attribute' => '']) }}">
                                        <i data-feather="trash" class="w-4 h-4 mr-1"></i>
                                    </a>
                                    {{-- accept and decline --}}
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div id="delete-confirmation-modal" class="modal" tabindex="-1" aria-hidden="true"
                style="padding-left: 0px;">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-body p-0">
                            <div class="p-5 text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="feather feather-x-circle w-16 h-16 text-danger mx-auto mt-3">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="15" y1="9" x2="9" y2="15"></line>
                                    <line x1="9" y1="9" x2="15" y2="15"></line>
                                </svg>
                                <div class="text-3xl mt-5">{{ __('messages.are_you_sure') }}</div>
                                <div class="text-slate-500 mt-2">
                                    {{ __('messages.delete_records_modal') }}
                                    <br>
                                    {{ __('messages.unable_to_redo') }}
                                </div>
                            </div>
                            <div class="px-5 pb-8 text-center">
                                <form id="deleteForm" action="" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" data-tw-dismiss="modal"
                                        class="btn btn-outline-secondary w-24 mr-1">
                                        {{ __('admin.cancel') }}
                                    </button>
                                    <button type="submit" class="btn btn-danger w-32" data-id="">
                                        {{ __('admin.delete', ['attribute' => '']) }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @include('auction::partials.accept-cancel-modals')
        </div>
        {{ $messages->links('vendor.pagination.tailwind') }}
    </div>
@endsection

@section('script')
    <script>
        $(".deleteBtn").on("click", function() {
            var id = $(this).data('id');
            $('#deleteForm').attr('action', `/dashboard/template/${id}`);
        });
    </script>
@endsection
