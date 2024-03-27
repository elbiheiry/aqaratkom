@extends('admin.layout.main')
@section('content')
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y box p-5 col-span-12 lg:col-span-12">
            <!-- BEGIN: Validation Form -->
            <form id="admin-form" action="{{ route('dashboard.messages-group.store') }}" method="POST">
                @csrf
                <input type="hidden" name="selectusers" id="selected-users">
                <div class="input-form ">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        {{ __('validation.attributes.name') }}
                        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
                    </label>
                    <input id="validation-form-1" type="text" name="name" class="form-control" required>
                    @error('name')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('name') }}</div>
                    @enderror
                    @error('selectusers')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('selectusers') }}</div>
                    @enderror
                </div>
                <div class="input-form">
                    <button class="btn btn-primary mt-5">
                        {{ __('admin.add', ['attribute' => '']) }}
                    </button>
                </div>
            </form> <!-- END: Validation Form -->
        </div>
        <!-- BEGIN: Data List -->
        <div class="intro-y box col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0 mr-2">
                <div class="w-56 relative text-slate-500">
                    <select class="tom-select full-width type-input" placeholder="نوع الحساب" name="type[]"
                        multiple="multiple">
                        <option value="customer">باحث</option>
                        <option value="owner">مالك</option>
                        <option value="company">شركة</option>
                        <option value="marketer">مسوق</option>
                    </select>
                </div>
            </div>
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0 mr-2">
                <div class="w-56 relative text-slate-500">
                    <select class="form-control " name="account" id="account_input">
                        <option>{{ __('admin.select', ['attribute' => __('admin.authorize_status')]) }}</option>
                        <option value="1">{{ __('admin.is_authorized') }}</option>
                        <option value="0">{{ __('admin.not_authorized') }}</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="intro-y box col-span-12 overflow-auto " id="users-table">
            {{-- @include('message::groups.users') --}}
        </div>
    </div>
@endsection
@push('scriptsStack')
    <script>
        let selectedUsers = [];

        function checkAll() {
            let checkboxes = document.querySelectorAll('.user1');
            selectedUsers = [];

            checkboxes.forEach(function(checkbox) {
                checkbox.checked = document.getElementById('users').checked;
                if (checkbox.checked) {
                    selectedUsers.push(checkbox.value);
                }
            });

            updateHiddenInput();
        }

        function checkone(checkbox) {
            let userId = checkbox.value;

            if (checkbox.checked) {
                selectedUsers.push(userId);
            } else {
                let index = selectedUsers.indexOf(userId);
                if (index !== -1) {
                    selectedUsers.splice(index, 1);
                }
            }

            updateHiddenInput();
        }

        function updateHiddenInput() {
            document.getElementById('selected-users').value = selectedUsers.join(',');
        }

        document.querySelector('.type-input').addEventListener('change', function(e) {
            var account = document.getElementById('account_input').value;
            var selectedTypes = Array.from(this.selectedOptions).map(option => option
                .value); // Get an array of selected values

            console.log(account, selectedTypes);

            axios.post("{{ route('dashboard.messages-users.data') }}", {
                    account: account,
                    type: selectedTypes
                })
                .then(function(response) {
                    console.log(response.data);
                    $('#users-table').html(response.data);
                })
                .catch(function(error) {
                    console.error('Error:', error);
                });
        });

        document.getElementById('account_input').addEventListener('change', function(e) {
            var account = document.getElementById('account_input').value;
            var selectedTypes = Array.from(document.querySelector('.type-input').selectedOptions).map(option =>
                option
                .value); // Get an array of selected values

            console.log(account, selectedTypes);

            axios.post("{{ route('dashboard.messages-users.data') }}", {
                    account: account,
                    type: selectedTypes
                })
                .then(function(response) {
                    console.log(response.data);
                    $('#users-table').html(response.data);
                })
                .catch(function(error) {
                    console.error('Error:', error);
                });
        });
    </script>
@endpush
