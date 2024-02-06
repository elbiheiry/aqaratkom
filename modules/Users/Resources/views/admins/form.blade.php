                <div class="input-form">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        {{ __('validation.attributes.name') }}
                        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                    </label>
                    <input id="validation-form-1" type="text" name="name" class="form-control"
                        placeholder="John Legend" minlength="3" value="{{ $user->name ?? old('name') }}" required>
                    @error('name')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('name') }}</div>
                    @enderror
                </div>
                <div class="input-form mt-3">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        {{ __('validation.attributes.email') }}
                        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, valid email</span> --}}
                    </label>
                    <input id="validation-form-1" type="email" name="email" class="form-control"
                        placeholder="hello@example.com" minlength="3" value="{{ $user->email ?? old('email') }}"
                        required>
                    @error('email')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('email') }}</div>
                    @enderror
                </div>
                <div class="input-form mt-3">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        {{ __('validation.attributes.password') }}
                        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, valid email</span> --}}
                    </label>
                    <input id="validation-form-1" type="text" name="password" class="form-control" minlength="3"
                        value="{{ old('password') }}" @if (!isset($user)) required @endif>
                    @error('password')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('password') }}</div>
                    @enderror
                </div>

                <div class="mt-3">
                    <label for="crud-form-2" class="form-label">{{ __('admin.role') }}</label>
                    <select data-placeholder="اختر" name="roles[]" class="tom-select w-full" id="crud-form-2" multiple>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}"
                                @isset($user)
                                    {{ $user->hasRole($role->name) ? 'selected' : '' }}
                                @endisset>
                                {{ $role->name }}</option>
                        @endforeach
                    </select>
                    @error('roles')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('roles') }}</div>
                    @enderror
                </div>
