@include('estate::form')
@section('special-data')
    صصص
    <div class="input-form">

        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
            {{ __('validation.attributes.price') }}
            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
        </label>
        <input id="validation-form-1" type="number" name="price" class="form-control" placeholder="" min="1"
            value="{{ isset($model) ? $model->price : old('price') }}" required>
        @error('price')
            <div class="pristine-error text-danger mt-2">{{ $errors->first('price') }}</div>
        @enderror
    </div>

    <div class="input-form mt-3">
        <label for="type" class="form-label">{{ __('admin.ad_type.main') }}</label>
        <select data-placeholder="Select your favorite actors" name="type" class="tom-select w-full" id="type"
            required>
            <option></option>
            <option value="sell"{{ isset($model) ? $model->type == 'sell' : 'selected' }}>{{ __('admin.ad_type.sell') }}
            </option>
            <option value="rent"{{ isset($model) ? $model->type == 'rent' : 'selected' }}>{{ __('admin.ad_type.rent') }}
            </option>

        </select>
    </div>
@endsection
@include('partials.map-component')


@push('scriptsStack')
    @include('partials.map-scripts')
    @include('estate::scripts')
@endpush
