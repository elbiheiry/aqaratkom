@extends('admin.layout.main')

@section('content')
    <div class="intro-y flex items-center mt-8">
        <h2 class="text-lg font-medium ml-auto">
            تعديل بيانات الطلب
        </h2>
    </div>

    <div class="grid grid-cols-12 gap-6 mt-5">

        <div class="intro-y box p-5 col-span-12 lg:col-span-6">
            {{-- {{ dd($errors) }} --}}
            <!-- BEGIN: Validation Form -->
            <form id="admin-form"
                action="{{ route('dashboard.estaterequest.update', ['estateRequest' => $estateRequest->uuid]) }}"
                method="POST" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="intro-y p-5">

                    <div class="input-form mt-3">
                        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                            {{ __('validation.attributes.name') }}
                            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                        </label>
                        <input id="validation-form-1" type="text" name="full_name" class="form-control" placeholder=""
                            minlength="3" maxlength="120" value="{{ $estateRequest->full_name }}" required>
                        @error('full_name')
                            <div class="pristine-error text-danger mt-2">{{ $errors->first('full_name') }}</div>
                        @enderror
                    </div>
                    <div class="input-form mt-3">
                        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                            رقم الهوية
                            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                        </label>
                        <input id="validation-form-1" type="text" name="nationality_id" class="form-control"
                            placeholder="" value="{{ $estateRequest->nationality_id }}" required>
                        @error('nationality_id')
                            <div class="pristine-error text-danger mt-2">{{ $errors->first('nationality_id') }}</div>
                        @enderror
                    </div>
                    <div class="input-form mt-3">
                        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                            تاريخ الميلاد
                            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                        </label>
                        <input id="validation-form-1" type="date" name="birth_date" class="form-control"
                            value="{{ \Carbon\Carbon::parse($estateRequest->birth_date)->format('Y-m-d') }}" required>
                        @error('birth_date')
                            <div class="pristine-error text-danger mt-2">{{ $errors->first('birth_date') }}</div>
                        @enderror
                    </div>
                    <div class="input-form mt-3">
                        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                            الوصف
                            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                        </label>
                        <textarea id="validation-form-1" name="description" class="form-control"required>{{ $estateRequest->description }}</textarea>
                        @error('description')
                            <div class="pristine-error text-danger mt-2">{{ $errors->first('description') }}</div>
                        @enderror
                    </div>
                    <div class="input-form mt-3">
                        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                            هدف العقار
                            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                        </label>
                        <select name="type" class="form-control">

                            <option value="sell" {{ $estateRequest->type == 'sell' ? 'selected' : '' }}>بيع</option>
                            <option value="rent" {{ $estateRequest->type == 'rent' ? 'selected' : '' }}>إيجار</option>
                        </select>
                    </div>
                    <div class="input-form mt-3">
                        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                            السعر
                            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                        </label>
                        <input id="validation-form-1" type="number" name="price" class="form-control" placeholder=""
                            value="{{ $estateRequest->price }}" required>
                        @error('price')
                            <div class="pristine-error text-danger mt-2">{{ $errors->first('price') }}</div>
                        @enderror
                    </div>

                    <div class="input-form mt-3">
                        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                            المساحة
                            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                        </label>
                        <input id="validation-form-1" type="number" name="area" class="form-control" placeholder=""
                            value="{{ $estateRequest->area }}" required>
                        @error('area')
                            <div class="pristine-error text-danger mt-2">{{ $errors->first('area') }}</div>
                        @enderror
                    </div>
                    <div class="input-form mt-3">
                        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                            المدينة
                            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                        </label>
                        <select name="city_id" class="form-control">
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}"
                                    {{ $city->id == $estateRequest->city_id ? 'selected' : '' }}>{{ $city->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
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
