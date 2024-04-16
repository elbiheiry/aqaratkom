@extends('admin.layout.main')
@section('content')
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
            @can('create_group')
                <a href="{{ route('dashboard.messages-group.create') }}"
                    class="btn btn-primary shadow-md mr-2">{{ __('admin.add', ['attribute' => '']) }}</a>
            @endcan
        </div>
        <!-- BEGIN: Data List -->
        <div class="intro-y box col-span-12 overflow-auto ">
            <table class="table table-report -mt-2">
                <thead>
                    <tr>
                        <th class="text-center whitespace-nowrap">{{ __('validation.attributes.id') }}</th>
                        <th class="text-center whitespace-nowrap">تاريخ الإضافة</th>
                        <th class="text-center whitespace-nowrap">إسم المجموعة</th>
                        <th class="text-center whitespace-nowrap">عدد المستخدمين</th>
                        {{-- <th class="text-center whitespace-nowrap">{{ __('admin.status') }}</th> --}}
                        <th class="text-center whitespace-nowrap">{{ __('admin.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @foreach ($groups as $index => $group)
                        <tr class="intro-x">

                            <td class="w-40">
                                {{ $index + 1 }}
                            </td>
                            <td class="w-40">
                                {{ $group->created_at->format('d-m-Y h:i') }}
                            </td>
                            <td class="w-40">
                                {{ $group->name }}
                            </td>
                            <td class="w-40">
                                {{ $group->users->count() }}
                            </td>
                            <td class="table-report__action w-56">
                                <div class="flex justify-start items-center">
                                    <a class="btn btn-primary items-center mr-3"
                                        href="{{ route('dashboard.messages-group.edit', $group->id) }}"
                                        title="{{ __('admin.update', ['attribute' => '']) }}">
                                        <i data-feather="check-square" class="w-4 h-4 mr-1"></i>
                                    </a>
                                    <a class="btn btn-danger items-center mr-3 deleteBtn" href="javascript:;"
                                        data-id="{{ $group->id }}" data-tw-toggle="modal"
                                        data-tw-target="#delete-confirmation-modal"
                                        title="{{ __('admin.delete', ['attribute' => '']) }}">
                                        <i data-feather="trash" class="w-4 h-4 mr-1"></i>
                                    </a>
                                    {{-- accept and decline --}}
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div id="delete-confirmation-modal" class="modal" tabindex="-1" aria-hidden="true" style="padding-left: 0px;">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-body p-0">
                            <div class="p-5 text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="feather feather-x-circle w-16 h-16 text-danger mx-auto mt-3">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="15" y1="9" x2="9" y2="15"></line>
                                    <line x1="9" y1="9" x2="15" y2="15"></line>
                                </svg>
                                <div class="text-3xl mt-5">{{ __('messages.are_you_sure') }}</div>
                                <div class="text-slate-500 mt-2">
                                    {{ __('messages.delete_records_modal') }}
                                    <br>
                                    {{ __('messages.unable_to_redo') }}
                                </div>
                            </div>
                            <div class="px-5 pb-8 text-center">
                                <form id="deleteForm" action="" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" data-tw-dismiss="modal"
                                        class="btn btn-outline-secondary w-24 mr-1">
                                        {{ __('admin.cancel') }}
                                    </button>
                                    <button type="submit" class="btn btn-danger w-32" data-id="">
                                        {{ __('admin.delete', ['attribute' => '']) }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @include('auction::partials.accept-cancel-modals')
        </div>
        {{ $groups->links('vendor.pagination.tailwind') }}
    </div>
@endsection

@section('script')
    <script>
        $(".deleteBtn").on("click", function() {
            var id = $(this).data('id');
            $('#deleteForm').attr('action', `/dashboard/group/${id}`);
        });
    </script>
@endsection
