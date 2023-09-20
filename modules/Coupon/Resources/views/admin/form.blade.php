<div class="input-form">
    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
        {{ __('validation.attributes.name') }}
        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
    </label>
    <input id="validation-form-1" type="text" name="name" class="form-control" minlength="3" maxlength="120"
        value="{{ $coupon->name ?? old('name') }}" required>
    @error('name')
        <div class="pristine-error text-danger mt-2">{{ $errors->first('name') }}</div>
    @enderror
</div>
<div class="input-form">
    <label for="validation-form-2" class="form-label w-full flex flex-col sm:flex-row">
        Code
        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
    </label>
    <input id="validation-form-2" type="text" name="code" class="form-control" minlength="3" maxlength="120"
        value="{{ $coupon->code ?? old('code') }}" required>
    @error('code')
        <div class="pristine-error text-danger mt-2">{{ $errors->first('code') }}</div>
    @enderror
</div>

<div class="input-form">
    <label for="validation-form-3" class="form-label w-full flex flex-col sm:flex-row">
        Type
        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
    </label>
    <input id="validation-form-3" type="text" name="type" class="form-control" minlength="3" maxlength="120"
        value="{{ $coupon->type ?? old('type') }}" required>
    @error('type')
        <div class="pristine-error text-danger mt-2">{{ $errors->first('type') }}</div>
    @enderror
</div>

<div class="input-form">
    <label for="validation-form-4" class="form-label w-full flex flex-col sm:flex-row">
        Value
        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
    </label>
    <input id="validation-form-4" type="text" name="value" class="form-control"
        value="{{ $coupon->value ?? old('value') }}" required>
    @error('value')
        <div class="pristine-error text-danger mt-2">{{ $errors->first('value') }}</div>
    @enderror
</div>

<div class="input-form">
    <label for="validation-form-5" class="form-label w-full flex flex-col sm:flex-row">
        Max use
        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
    </label>
    <input id="validation-form-5" type="text" name="max_use" class="form-control"
        value="{{ $coupon->max_use ?? old('max_use') }}" required>
    @error('max_use')
        <div class="pristine-error text-danger mt-2">{{ $errors->first('max_use') }}</div>
    @enderror
</div>

<div class="input-form">
    <label for="validation-form-6" class="form-label w-full flex flex-col sm:flex-row">
        Start at
        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
    </label>
    <input id="validation-form-6" type="date" name="start_at" class="form-control"
        value="{{ $coupon->start_at ?? old('start_at') }}" required>
    @error('start_at')
        <div class="pristine-error text-danger mt-2">{{ $errors->first('start_at') }}</div>
    @enderror
</div>

<div class="input-form">
    <label for="validation-form-7" class="form-label w-full flex flex-col sm:flex-row">
        Expires at
        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
    </label>
    <input id="validation-form-7" type="date" name="expire_at" class="form-control"
        value="{{ $coupon->expire_at ?? old('expire_at') }}" required>
    @error('expire_at')
        <div class="pristine-error text-danger mt-2">{{ $errors->first('expire_at') }}</div>
    @enderror
</div>
