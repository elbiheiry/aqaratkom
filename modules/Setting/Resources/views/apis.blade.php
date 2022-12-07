@extends('admin.layout.main')

@section('content')
    <div class="grid grid-cols-12 gap-6 mt-5">
        <!-- BEGIN: Data List -->
        <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
            <table class="table table-report -mt-2">
                <thead>
                    <tr>
                        <th class="text-center whitespace-nowrap">{{ __('validation.attributes.name') }}</th>
                        <th class="text-center whitespace-nowrap">{{ __('sidebar.settings') }}</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <form action="{{ route('dashboard.settings-apis.update') }}" class="w-100" method="POST">
                        @csrf
                        @method('PUT')
                        @foreach ($settings as $key => $setting)
                            <tr class="intro-x">
                                <td class="w-40">
                                    {{ __('settings')[$key] }}
                                </td>
                                <td class="w-40">
                                    <input type="hidden" name="settings[{{ $loop->iteration }}][key]"
                                        value="{{ $key }}" />
                                    <input id="validation-form-1" type="text"
                                        name="settings[{{ $loop->iteration }}][value]" class="form-control" placeholder=""
                                        minlength="3" maxlength="120" required value="{{ $setting['value'] }}">
                                </td>
                            </tr>
                        @endforeach
                        <tr class="intro-x">
                            <td colspan="2"><button class="btn btn-primary">
                                    {{ __('admin.update', ['attribute' => '']) }}
                                </button></td>
                        </tr>

                    </form>
                </tbody>
            </table>

        </div>
    </div>
@endsection
