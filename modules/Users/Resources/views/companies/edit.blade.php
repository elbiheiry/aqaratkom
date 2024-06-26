@extends('admin.layout.main')

@section('content')
    <div class="intro-y flex items-center mt-8">
        <h2 class="text-lg font-medium ml-auto">
            {{ __('admin.update', ['attribute' => __('admin.users.company')]) }}
        </h2>
    </div>

    <div class="grid grid-cols-12 gap-6 mt-5">

        <div class="intro-y box col-span-12 lg:col-span-6">
            <!-- BEGIN: Validation Form -->
            <form id="admin-form" action="{{ route('dashboard.company.update', ['user' => $user->uuid]) }}" method="POST"
                enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="intro-y p-5">
                    <div id="form">
                        @include('users::companies.form')
                    </div>
                    <div class="input-form">
                        <button class="btn btn-primary mt-5">
                            {{ __('admin.update', ['attribute' => '']) }}
                        </button>
                    </div>
                </div>
            </form> <!-- END: Validation Form -->
            <!-- BEGIN: Failed Notification Content -->
            <div id="failed-notification-content" class="toastify-content hidden flex"> <i class="text-danger"
                    data-feather="x-circle"></i>
                <div class="ml-4 mr-4">
                    <div class="font-medium">{{ __('messages.something_happened') }}</div>
                </div>
            </div> <!-- END: Failed Notification Content -->
        </div>
    </div>
@endsection
@push('scriptsStack')
    <script src="{{ asset('landing/js/jquery-3.2.1.min.js') }}" type="text/javascript"></script>
    {{-- <script>
        $(document).on('change', '.type-input', function() {
            var input = $(this).val();

            if (input == 'marketer') {
                $('#admin-form').attr('action',
                    "{{ route('dashboard.marketer.update', ['user' => $user->uuid]) }}");
            } else if (input == 'company') {
                $('#admin-form').attr('action',
                    "{{ route('dashboard.company.update', ['user' => $user->uuid]) }}");
            } else if (input == 'owner') {
                $('#admin-form').attr('action',
                    "{{ route('dashboard.owner.update', ['user' => $user->uuid]) }}");
            }
            let chnageUrl = "";
            if (input == 'company') {
                chnageUrl = "{{ route('dashboard.change_type.company', ['user' => $user->uuid]) }}";
            } else if (input == 'owner' || input == 'customer') {
                chnageUrl = "{{ route('dashboard.change_type.owner', ['user' => $user->uuid]) }}";
            } else if (input == 'marketer') {
                chnageUrl = "{{ route('dashboard.change_type.marketer', ['user' => $user->uuid]) }}";
            }

            $.ajax({
                url: chnageUrl,
                data: {
                    type: input
                },
                method: "GET",
                success: function(response) {
                    $('#form').html(response)
                }
            });
        });
    </script> --}}
@endpush
