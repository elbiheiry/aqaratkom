@extends('admin.layout.main')

@section('content')
    <div class="intro-y flex items-center mt-8">
        <h2 class="text-lg font-medium ml-auto">
            {{ __('admin.update', ['attribute' => __('admin.ad')]) }}
        </h2>
    </div>

    <div class="grid grid-cols-12 gap-6 mt-5">

        <div class="intro-y box p-5 col-span-12 lg:col-span-6">
            {{-- {{ dd($errors) }} --}}
            <!-- BEGIN: Validation Form -->
            <form id="admin-form" action="{{ route('dashboard.ad.update', ['ad' => $model->uuid]) }}" method="POST"
                enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="intro-y p-5">
                    @if ($ad->is_license_request)
                        <div class="input-form mt-3">
                            <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                                {{ __('validation.attributes.name') }}
                                {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                            </label>
                            <input id="validation-form-1" type="text" name="estate[title]" class="form-control"
                                placeholder="" minlength="3" maxlength="120"
                                value="{{ isset($model) ? $model->estate->title : old('estate.title') }}" required>
                            @error('estate.title')
                                <div class="pristine-error text-danger mt-2">{{ $errors->first('estate.title') }}</div>
                            @enderror
                        </div>
                    @endif
                    @include('ad::ads.form')
                </div>
                <div class="input-form">
                    <button class="btn btn-primary mt-5">
                        {{ __('admin.update', ['attribute' => '']) }}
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
