@extends('admin.layout.main')
@section('content')
    <div class="grid grid-cols-12 gap-12 mt-5">
        <div class="intro-y box p-5 col-span-12 lg:col-span-12">
            <!-- BEGIN: Validation Form -->
            <form id="admin-form" action="{{ route('dashboard.messages-template.update', ['template' => $template->id]) }}"
                method="POST">
                @csrf
                @method('PUT')
                <div class="input-form ">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        {{ __('validation.attributes.name') }}
                        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                    </label>
                    <input id="validation-form-1" type="text" name="name" value="{{ $template->name }}"
                        class="form-control" required>
                    @error('name')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('name') }}</div>
                    @enderror
                </div>
                <div class="input-form mt-3">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        {{ __('validation.attributes.content') }}
                        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                    </label>
                    <input id="validation-form-1" type="text" name="content" value="{{ $template->content }}"
                        class="form-control" required>
                    @error('content')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('content') }}</div>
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
@endsection
