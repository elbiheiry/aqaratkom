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
@endsection
