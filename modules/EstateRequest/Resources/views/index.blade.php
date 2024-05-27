@extends('admin.layout.main')

@section('content')
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 overflow-auto ">
            <table class="table table-report -mt-2">
                <thead>
                    <tr>
                        <th class="text-center whitespace-nowrap">{{ __('validation.attributes.id') }}</th>
                        <th class="text-center whitespace-nowrap">{{ __('admin.created_at') }}</th>
                        <th class="text-center whitespace-nowrap">{{ __('validation.attributes.name') }}</th>
                        <th class="text-center whitespace-nowrap">{{ __('validation.attributes.mobile') }}</th>
                        <th class="text-center whitespace-nowrap">الهدف من العقار</th>
                        <th class="text-center whitespace-nowrap">نوع الطلب</th>
                        {{-- <th class="text-center whitespace-nowrap">{{ __('admin.status') }}</th> --}}
                        <th class="text-center whitespace-nowrap">{{ __('admin.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @foreach ($requests as $index => $request)
                        <tr class="intro-x">

                            <td class="w-40">
                                {{ $index + 1 }}
                            </td>
                            <td class="w-40">
                                {{ $request->created_at->format('d-m-Y h:i') }}
                            </td>
                            <td class="w-40">
                                {{ $request->full_name }}
                            </td>
                            <td class="w-40">
                                {{ $request->phone }}
                            </td>

                            <td class="w-40">
                                {{ $request->type == 'rent' ? 'ايجار' : 'بيع' }}
                            </td>

                            <td class="w-40">
                                {{ $request->is_paid_request == 1 ? 'مع عقد وساطة' : 'بدون عقد وساطة' }}
                            </td>
                            {{-- <td class="w-40">
                                {{ __('admin.approved_statuses')[$request->status->value] }}
                            </td> --}}
                            <td class="table-report__action w-56">
                                <div class="flex justify-start items-center">
                                    <a class="btn btn-warning items-center mr-3"
                                        title="{{ __('admin.show', ['attribute' => $request->uuid]) }}"
                                        href="{{ route('dashboard.estaterequest.show', ['estateRequest' => $request->uuid]) }}">
                                        <i data-feather="eye" class="w-4 h-4 mr-1"></i>
                                    </a>

                                    @if ($request->status != 'approved')
                                        <a class="btn btn-success items-center mr-3"
                                            href="{{ route('dashboard.estaterequest.confirmRequest', ['estateRequest' => $request->uuid]) }}"
                                            title="تاكيد الطلب">
                                            <i data-feather="info" class="w-4 h-4 mr-1"></i>
                                        </a>
                                    @endif
                                    @can('edit_estate_request')
                                        <a class="btn btn-primary items-center mr-3"
                                            href="{{ route('dashboard.estaterequest.edit', ['estateRequest' => $request->uuid]) }}"
                                            title="{{ __('admin.update', ['attribute' => '']) }}">
                                            <i data-feather="check-square" class="w-4 h-4 mr-1"></i>
                                        </a>
                                    @endcan
                                    @can('delete_estate_request')
                                        <a class="btn btn-danger items-center mr-3 deleteBtn" href="javascript:;"
                                            data-id="{{ $request->uuid }}" data-tw-toggle="modal"
                                            data-tw-target="#delete-confirmation-modal"
                                            title="{{ __('admin.delete', ['attribute' => '']) }}">
                                            <i data-feather="trash" class="w-4 h-4 mr-1"></i>
                                        </a>
                                    @endcan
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
        {{ $requests->links('vendor.pagination.tailwind') }}
    </div>
@endsection

@section('script')
    <script>
        $(".deleteBtn").on("click", function() {
            var id = $(this).data('id');
            $('#deleteForm').attr('action', `/dashboard/estate-requests/${id}/delete`);
        });
    </script>
@endsection
