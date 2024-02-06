                <div class="input-form w-1/2">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        {{ __('validation.attributes.name') }}
                        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                    </label>
                    <input id="validation-form-1" type="text" name="name" class="form-control"
                        placeholder="John Legend" minlength="3" value="{{ $role->name ?? old('name') }}" required>
                    @error('name')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('name') }}</div>
                    @enderror
                </div>
                <div class="grid grid-cols-2 gap-1 permissions mt-4">

                    @foreach ($modules as $module)
                        @foreach (['view', 'edit', 'create', 'delete', 'export', 'verify', 'export', 'featured', 'send-topic', 'send-message', 'toggle-block'] as $permission)
                            @isset($permissions[$permission . '_' . $module])
                                <div class="w-64">

                                    <div class="form-switch mt-2 ">
                                        <input type="checkbox" name="permissions[]" class="form-check-input inline-block"
                                            value="{{ $permissions[$permission . '_' . $module]['id'] }}"
                                            @isset($role)

                                {{ isset($role->formatted_permissions[$permissions[$permission . '_' . $module]['id']]) ? 'checked' : '' }}

                                @endisset>
                                        <label>{{ __('permission_modules')[$permission] . ' ' . __('permission_modules')[$module] }}</label>
                                    </div>
                                </div>
                            @endisset
                        @endforeach
                    @endforeach
                    @error('permissions')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('permissions') }}</div>
                    @enderror
                </div>
                {{-- <div class="input-form mt-3">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        Password
                        <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 8 characters</span>
                    </label>
                    <input id="validation-form-1" type="text" name="password" class="form-control"
                        placeholder="***********" minlength="8" required value="{{ old('password') ?: 'userPa$$w0rd' }}">
                    @error('password')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('password') }}</div>
                    @enderror
                </div> --}}

                @push('stylesStack')
                    <style>
                        .grid-cols-4 {
                            grid-template-columns: repeat(4, minmax(0, 1fr));
                        }
                    </style>
                @endpush
