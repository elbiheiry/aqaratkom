@include('estate::form')
@section('special-data')
@if (request()->routeIs('dashboard.auction.create'))
    <div class="input-form">
        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
            {{ __('validation.attributes.initial_price') }}
            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
        </label>
        <input id="validation-form-1" type="number" name="initial_price" class="form-control" placeholder=""
            min="1" value="{{ isset($model) ? $model->initial_price : old('initial_price') }}" required>
        @error('initial_price')
            <div class="pristine-error text-danger mt-2">{{ $errors->first('initial_price') }}</div>
        @enderror
    </div>

    <div class="input-form">
        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
            {{ __('validation.attributes.end_at') }}
            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
        </label>
        <input id="validation-form-1" type="date" name="end_at" class="form-control" placeholder="" min="1"
            value="{{ isset($model) ? $model->end_at : old('end_at') }}" required>
        @error('end_at')
            <div class="pristine-error text-danger mt-2">{{ $errors->first('end_at') }}</div>
        @enderror
    </div>
@endif
@endsection
@include('partials.map-component')


@push('scriptsStack')
    @include('partials.map-scripts')
    @include('estate::scripts')
@endpush
