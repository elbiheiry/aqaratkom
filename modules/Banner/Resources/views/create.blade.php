@extends('admin.layout.main')

@section('content')
    <div class="intro-y flex items-center mt-8">
        <h2 class="text-lg font-medium ml-auto">
            {{ __('admin.add', ['attribute' => '']) }}
        </h2>
    </div>

    <div class="grid grid-cols-12 gap-6 mt-5">

        <div class="intro-y col-span-12 lg:col-span-6">
            <!-- BEGIN: Validation Form -->
            <form id="admin-form" action="{{ route('dashboard.banner.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group row">
                    <label for="image" class="col-md-2 col-form-label">{{ __('validation.attributes.image') }}</label>
                    <div class="col-md-10">
                        <input class="form-control @error('image') is-invalid @enderror" type="file"
                            accept="image/*,video/mp4" id="back_input" name="image">
                        @error('image')
                            <span class="invalid-feedback" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="form-group row" id="cover-section">
                    <label for="cover" class="col-md-2 col-form-label">{{ __('validation.attributes.cover') }}</label>
                    <div class="col-md-10">
                        <input class="form-control @error('image') is-invalid @enderror" type="file" accept="image/*"
                            id="back_input" name="cover">
                        @error('cover')
                            <span class="invalid-feedback" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="form-group row">
                    <label for="ad-select" class="form-label">{{ __('validation.attributes.type') }}</label>
                    <select data-placeholder="اختر" name="type" class=" w-full ad-select" id="type-select" required>
                        <option value=""></option>
                        @foreach (__('banner_types') as $key => $value)
                            <option value="{{ $key }}" @if (old('type') == $key) selected @endif>
                                {{ $value }}</option>
                        @endforeach
                    </select> @error('type')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('type') }}</div>
                    @enderror
                </div>
                <div class="form-group row d-none" id="link-section">
                    <label for="link" class="col-md-2 col-form-label">{{ __('validation.attributes.link') }}</label>
                    <div class="col-md-10">
                        <input class="form-control @error('link') is-invalid @enderror" type="url" id="back_input"
                            name="link">
                        @error('link')
                            <span class="invalid-feedback" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
                {{-- {{ dd(old('type')) }} --}}
                <div class="form-group row d-none" id="ad-section">
                    <label for="ad-select" class="form-label">{{ __('validation.attributes.ad') }}</label>
                    <select data-placeholder="اختر" name="ad_id" class=" w-full ad-select" id="ad-select">
                        <option value=""></option>
                    </select> @error('ad_id')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('ad_id') }}</div>
                    @enderror
                </div>
                <div class="form-group row d-none" id="company-section">
                    <label for="company-select" class="form-label">{{ __('validation.attributes.company') }}</label>
                    <select data-placeholder="اختر" name="company_id" class=" w-full company-select" id="company-select">
                        <option value=""></option>
                    </select> @error('company_id')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('company_id') }}</div>
                    @enderror
                </div>
                <div class="form-group row d-none" id="marketer-section">
                    <label for="marketer-select" class="form-label">{{ __('validation.attributes.marketer') }}</label>
                    <select data-placeholder="اختر" name="marketer_id" class=" w-full marketer-select" id="marketer-select">
                        <option value=""></option>
                    </select> @error('marketer_id')
                        <div class="pristine-error text-danger mt-2">{{ $errors->first('marketer_id') }}</div>
                    @enderror
                </div>
                <div class="input-form">
                    <button class="btn btn-primary mt-5">
                        {{ __('admin.add', ['attribute' => '']) }}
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
@endsection


@section('script')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <script>
        // console.log('test');
        new TomSelect('#ad-select', {
            valueField: 'uuid',
            labelField: 'title',
            searchField: 'title',
            preload: true,
            // fetch remote dat
            load: function(query, callback) {

                var url = "{{ route('ad.search') }}?search=" + encodeURIComponent(query);
                fetch(url)
                    .then(response => response.json())
                    .then(json => {

                        callback(json);
                    }).catch(() => {
                        callback();
                    });

            },
        });
        new TomSelect('#company-select', {
            valueField: 'uuid',
            labelField: 'name',
            searchField: ['name', 'phone', 'email'],
            preload: true,
            // fetch remote dat
            load: function(query, callback) {

                var url = "{{ route('companies.search') }}?search=" + encodeURIComponent(query);
                fetch(url)
                    .then(response => response.json())
                    .then(json => {
                        console.log(json);
                        callback(json.companies);
                    }).catch(() => {
                        callback();
                    });

            },
        });
        new TomSelect('#marketer-select', {
            valueField: 'uuid',
            labelField: 'name',

            searchField: ['name', 'phone', 'email'],
            preload: true,
            // fetch remote dat
            load: function(query, callback) {

                var url = "{{ route('marketers.search') }}?search=" + encodeURIComponent(query);
                fetch(url)
                    .then(response => response.json())
                    .then(json => {
                        callback(json.marketers);
                    }).catch(() => {
                        callback();
                    });

            },
        });
        let adSection = document.getElementById('ad-section');
        let companySection = document.getElementById('company-section');
        let marketerSection = document.getElementById('marketer-section');
        let linkSection = document.getElementById('link-section');
        let coverSection = document.getElementById('cover-section');

        const loadSelects = (value) => {
            console.log(value);
            if (value == 'ad') {
                adSection.classList.remove('d-none');
                companySection.classList.add('d-none');
                marketerSection.classList.add('d-none');
                coverSection.classList.add('d-none');
                return;
            }
            if (value == 'marketer') {
                adSection.classList.add('d-none');
                companySection.classList.add('d-none');
                marketerSection.classList.remove('d-none');
                linkSection.classList.add('d-none');
                coverSection.classList.add('d-none');
                return;
            }
            if (value == 'company') {
                adSection.classList.add('d-none');
                companySection.classList.remove('d-none');
                marketerSection.classList.add('d-none');
                linkSection.classList.add('d-none');
                coverSection.classList.add('d-none');
                return;
            }
            if (value == 'external_link') {
                adSection.classList.add('d-none');
                companySection.classList.add('d-none');
                marketerSection.classList.add('d-none');
                linkSection.classList.remove('d-none');
                coverSection.classList.add('d-none');
                return;
            }
            if (value == 'video') {
                adSection.classList.add('d-none');
                companySection.classList.add('d-none');
                marketerSection.classList.add('d-none');
                coverSection.classList.remove('d-none');
                linkSection.classList.add('d-none');
                return;
            }
            adSection.classList.add('d-none');
            companySection.classList.add('d-none');
            marketerSection.classList.add('d-none');
            linkSection.classList.add('d-none');
            coverSection.classList.add('d-none');
        }
        @if (old('type'))
            loadSelects("{{ old('type') }}");
        @endif
        document.getElementById('type-select').onchange = function() {
            loadSelects(this.value);
        }
    </script>
@endsection

@push('stylesStack')
    <style>
        .d-none {
            display: none !important;
        }
    </style>
@endpush
