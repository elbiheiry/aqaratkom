@extends('admin.layout.main')

@section('content')
    <div class="intro-y flex items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">
            Add new admin
        </h2>
    </div>

    <div class="grid grid-cols-12 gap-6 mt-5">

        <div class="intro-y col-span-12 lg:col-span-6">
            <!-- BEGIN: Validation Form -->
            <form id="admin-form" action="{{ route('admin.update', $user) }}" method="POST">
                @method('PUT')
                @csrf
                <div class="input-form">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        Name
                        <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span>
                    </label>
                    <input id="validation-form-1" type="text" name="name" class="form-control"
                        placeholder="John Legend" minlength="3" value="{{ old('name') ?: $user->name  }}" required>
                    @error('name')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('name') }}</div>
                    @enderror
                </div>
                <div class="input-form mt-3">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        Email
                        <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, valid email</span>
                    </label>
                    <input id="validation-form-1" type="email" name="email" class="form-control"
                        placeholder="hello@example.com" minlength="3" value="{{ old('email') ?: $user->email }}" required>
                    @error('email')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('email') }}</div>
                    @enderror
                </div>
                <div class="input-form mt-3">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        Phone
                        <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, valid phone number</span>
                    </label>
                    <input id="validation-form-1" type="text" name="phone" class="form-control"
                        placeholder="+966512345678" minlength="11" value="{{ old('phone') ?: $user->phone }}" required>
                    @error('phone')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('phone') }}</div>
                    @enderror
                </div>
                <div class="input-form mt-3">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        Password
                        <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 8 characters</span>
                    </label>
                    <input id="validation-form-1" type="text" name="password" class="form-control"
                        placeholder="***********" minlength="8" value="{{ old('password') }}">
                    @error('password')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('password') }}</div>
                    @enderror
                </div>
                <div class="input-form">
                    <button class="btn btn-primary mt-5">
                        Edit
                    </button>
                </div>
        </div>
        </form> <!-- END: Validation Form -->
        <!-- BEGIN: Failed Notification Content -->
        <div id="failed-notification-content" class="toastify-content hidden flex"> <i class="text-danger"
                data-feather="x-circle"></i>
            <div class="ml-4 mr-4">
                <div class="font-medium">Registration failed!</div>
                <div class="text-slate-500 mt-1"> Please check the fileld form. </div>
            </div>
        </div> <!-- END: Failed Notification Content -->
    </div>
    </div>
@endsection
