@if ($filter != 'age')

    @foreach ($filters as $key => $filter)
        <div class="intro-y box mt-5">
            <div
                class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                <h2 class="font-medium text-base ml-auto">
                    {{ $filter->name }}
                </h2>
            </div>
            <div id="header" class="p-5">
                <div class="preview">
                    <select data-placeholder="اكتب القيم" name="values[{{ $key }}][]"
                        class="tom-select values-select w-full" multiple>
                        @foreach ($filter->values as $value)
                            <option value="{{ $value }}" selected>{{ $value }}</option>
                        @endforeach
                    </select>
                    @error("values.$filter->id.*")
                        <div class="pristine-error text-danger mt-2">{{ $errors->first("values.$filter->id.*") }}</div>
                    @enderror
                </div>

            </div>
        </div>
    @endforeach
@else
    <h2>{{ $filters->first()->name }}</h2>
    @foreach ($filters->first()->values as $key => $value)
        <div class="input-form">
            <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                {{ __('validation.attributes.name') }}
                {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
            </label>
            <input id="validation-form-1" type="text" name="values[{{ $key }}][name]" class="form-control"
                placeholder="رياض" minlength="3" maxlength="120" value="{{ $value['name'] }}" required>
            @error("values.$key.name")
                <div class="pristine-error text-danger mt-2">{{ $errors->first("values.$key.name") }}</div>
            @enderror
        </div>
        <div class="input-form">
            <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                {{ __('validation.attributes.min') }}
                {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
            </label>
            <input name="values[{{ $key }}][values][0]" value="{{ $value['values'][0] }}"
                class="form-control" type="number" required />
            @error("values.$key.name")
                <div class="pristine-error text-danger mt-2">{{ $errors->first("values.$key.values.0") }}</div>
            @enderror
        </div>
        <div class="input-form">
            <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                {{ __('validation.attributes.max') }}
                {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
            </label>
            <input name="values[{{ $key }}][values][1]" value="{{ $value['values'][1] }}"
                class="form-control"type="number" required />
            @error("values.$key.name")
                <div class="pristine-error text-danger mt-2">{{ $errors->first("values.$key.values.1") }}</div>
            @enderror
        </div>

        <hr>
    @endforeach
@endif
@push('scriptsStack')
    <script>
        $('#tomselect-1-tomselected.dropdown-input').on('input', function(e) {
            $(this).val($(this).val().replace(/[^0-9]/g, ''));
        });
        $('#tomselect-2-tomselected.dropdown-input').on('input', function(e) {
            $(this).val($(this).val().replace(/[^0-9]/g, ''));
        });
    </script>
@endpush
