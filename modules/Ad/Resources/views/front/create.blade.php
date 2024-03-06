@extends('front-end.main')
@push('custom-style')
    <style>
        .form-wizard .form-control {
            padding-left: 15px;
        }

        .img-thumb {
            cursor: pointer;
            background: rgb(208, 208, 208) 0% 0% no-repeat padding-box;
            border-radius: 1rem;
            /* width: 10rem; */
            height: 13rem;
            margin: 0.5rem 0.7rem;

        }

        .relative {
            position: relative;
        }

        .absolute {
            position: absolute;
        }

        .top-1 {
            top: 1rem;
        }

        .left-1 {
            left: 1rem;
        }

        .hidden {
            display: none;
        }

        .btnRemove {
            cursor: pointer;
            color: #fff !important;
            background-color: #F44336;
            border-radius: 50%;
            width: 1.3rem;
            height: 1.3rem;
            text-align: center;
        }

        .img-wrapper {
            width: 80%;
            height: 100%;
            position: relative;
            z-index: 99999;
            display: flex;
            align-items: center;
        }

        .video-uploader {
            cursor: pointer;
            background: rgb(208, 208, 208) 0% 0% no-repeat padding-box;
            border-radius: 1rem;
            width: 40rem;
            height: 13rem;
        }

        .head-title {
            background-color: #262F6A;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
    </style>
@endpush
@section('content')
    <section class="wizard-section">
        <div class="container">
            <div class="row no-gutters">
                <div class="col-md-12">
                    <div class="form-wizard">

                        <form action="{{ route('front.ad.store') }}" id="submitForm" method="post" role="form"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="form-wizard-header">
                                <ul class="list-unstyled form-wizard-steps clearfix">
                                    <li class="active" data-validation="image">
                                        <span>1</span>
                                        <h1>صور العقار</h1>
                                    </li>
                                    <li data-validation="static-details">
                                        <span>2</span>
                                        <h1>تفاصيل العقار</h1>
                                    </li>
                                    <li data-validation="static-details-second">
                                        <span>3</span>
                                        <h1>مواصفات العقار</h1>
                                    </li>
                                    <li data-validation="default">
                                        <span>4</span>
                                        <h1>عنوان العقار</h1>
                                    </li>
                                </ul>
                            </div>
                            <input type="hidden" name="license_number" value="{{ session('license_number') }}"
                                id="license_number">
                            <input type="hidden" name="nationality_number" value="{{ session('nationality_number') }}"
                                id="nationality_number">
                            <input type="hidden" name="nationality_type" value="{{ session('nationality_type') }}"
                                id="nationality_type">
                            <fieldset class="wizard-fieldset show">
                                <div class="aqar-detalis">
                                    <h2>صور العقار</h2>
                                    <div id="form-upload">
                                        <div class="form-group">
                                            <label for="" style="padding-bottom: 20px;">اختار صور عقارك</label>
                                            {{-- <input type="file" class="form-control" name="media[]" multiple
                                                id="upload-img" accept="image/*" /> --}}
                                        </div>
                                        <div class=" row ">
                                            @for ($i = 0; $i < 9; $i++)
                                                <div class=" img-thumb col-md-4 col-12 col-lg-2 relative"
                                                    id="img-thumb-{{ $i }}">

                                                    <span class="text-danger top-1 absolute left-1 hidden btnRemove"
                                                        onclick="deleteImage({{ $i }})"
                                                        id="btnRemove-{{ $i }}">X</span>
                                                    <div class="img-wrapper"
                                                        onclick="openImageUploader({{ $i }})">
                                                        <img style="margin: 0 50%;"
                                                            src="{{ asset('front-end/images/image_uploader.svg') }}" />
                                                    </div>
                                                    <input type="file" id="image-uploader-{{ $i }}"
                                                        accept="image/*" name="media[]" class="form-control imgUploaders"
                                                        onchange="changeBackground(this, {{ $i }})"
                                                        style="display: none;" />
                                                </div>
                                            @endfor

                                        </div>
                                        <div class="adding-video">
                                            <h2>إضافة فيديو</h2>
                                            <div class="video-uploader relative" id="video-uploader">
                                                <span class="text-danger top-1 absolute left-1 hidden btnRemove"
                                                    onclick="deleteVideo()" id="btnRemove">X</span>
                                                <div class="img-wrapper" onclick="openVideoUploader()">
                                                    <img style="margin: 0px 55%;"
                                                        src="{{ asset('front-end/images/video_uploader.svg') }}" />

                                                    <video id="video" width="100%" class="hidden"
                                                        style="margin-top:50px;max-width: 50rem;width: 50rem;height: 100%;"
                                                        controls></video>
                                                </div>
                                            </div>
                                            <input id="video_uploader" class="form-control hidden" type="file"
                                                accept="video/mp4" name="media[]" onchange="changeVideoBackground(this)">
                                        </div>
                                        <div class="invalid-feedback" id="images-error-message">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group clearfix  confim-info"><a href="javascript:;"
                                                onclick="validateImagesCount()" class="form-wizard-next-btn float-right">
                                                استمرار
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <fieldset class="wizard-fieldset">
                                <div class="aqar-detalis static-details">
                                    <h2>تفاصيل العقار</h2>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>العنوان للاعلان</label>
                                                <input id="validation-form-1" type="text" name="estate[title]"
                                                    class="form-control  @error('estate.title') is-invalid @enderror required-field length-field"
                                                    data-title="عنوان للاعلان" data-length-min="3" data-length-max="50"
                                                    placeholder="" minlength="3" maxlength="50"
                                                    value="{{ isset($model) ? $model->estate->title : old('estate.title') }}"
                                                    required placeholder="الرجاء كتابة عنوان مختصر للعقار">
                                                <div class="invalid-feedback">
                                                    @error('estate.title')
                                                        {{ $errors->first('estate.title') }}
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>عنوان العقار</label>
                                                <input id="validation-form-1" type="text" name="estate[address]"
                                                    class="form-control  @error('estate.title') is-invalid @enderror required-field length-field"
                                                    data-title="عنوان العقار" data-length-min="3" data-length-max="120"
                                                    placeholder="" minlength="3" maxlength="120"
                                                    value="{{ isset($model) ? $model->estate->address : old('estate.address') }}"
                                                    required>
                                                <div class="invalid-feedback">
                                                    @error('estate.address')
                                                        {{ $errors->first('estate.address') }}
                                                    @enderror
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first" id="price">
                                                <label>السعر</label>
                                                <input id="validation-form-1" type="number" name="price"
                                                    class="form-control  @error('price') is-invalid @enderror @error('price_of_meters') is-invalid @enderror required-field"
                                                    style="padding-left: 12%;" data-title="السعر" placeholder=""
                                                    min="1"
                                                    value="{{ isset($model) ? $model->price : old('price') }}"
                                                    max="100000000000" required>
                                                <span class="define">ر .س</span>

                                                <div class="invalid-feedback">
                                                    @error('price')
                                                        {{ $errors->first('price') }}
                                                    @enderror
                                                    @error('price_of_meters')
                                                        {{ $errors->first('price_of_meters') }}
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 row" id="ad-details">
                                            <div class="col-12">
                                                <p class="head-title">معلومات الإعلان في الهيئة العامة للعقار</p>
                                            </div>

                                        </div>
                                        {{-- <div class="col-md-6">
                                            <div class="first">
                                                <label>نوع الاعلان</label>
                                                <select data-title="نوع الاعلان" data-placeholder="اختر" name="type"
                                                    class="tom-select w-full required-field" id="type" required
                                                    onchange="changePriceType(this.value)" style="width:100%">
                                                    <option></option>
                                                    <option
                                                        value="sell"{{ isset($model) ? ($model->type->value == 'sell' ? 'selected' : '') : '' }}>
                                                        {{ __('admin.ad_type.sell') }}
                                                    </option>
                                                    <option
                                                        value="rent"{{ isset($model) ? ($model->type->value == 'rent' ? 'selected' : '') : '' }}>
                                                        {{ __('admin.ad_type.rent') }}
                                                    </option>

                                                </select>
                                                <div class="invalid-feedback">
                                                    @error('type')
                                                        {{ $errors->first('type') }}
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>المساحة</label>
                                                <input id="validation-form-1" type="number" name="estate[area]"
                                                    class="form-control required-field" placeholder="" min="1"
                                                    data-title="المساحة" style="padding-left: 12%;"
                                                    value="{{ isset($model) ? $model->estate->area : old('estate.area') }}"
                                                    max="1000000000" required>
                                                <span class="define">متر٢</span>
                                                <div class="invalid-feedback">
                                                    @error('estate.area')
                                                        {{ $errors->first('estate.area') }}
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>الوصف</label>
                                                <textarea id="update-profile-form-5" name="estate[description]" class="form-control required-field length-field"
                                                    data-title="الوصف" placeholder="" data-length-min="3" data-length-max="2000" required>{{ isset($model) ? $model->estate->description : old('estate.description') }}</textarea>
                                                <div class="invalid-feedback">
                                                    @error('estate.description')
                                                        {{ $errors->first('estate.description') }}
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label for="category-select"
                                                    class="form-label">{{ __('validation.attributes.category') }}</label>
                                                <select data-placeholder="اختر" name="estate[category]"
                                                    class="tom-select w-full required-field" data-title="الفئة"
                                                    style="width:100%" id="category-select">
                                                    <option value=""></option>
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}"
                                                            data-check="{{ $category->is_building }}"
                                                            data-is-price="{{ $category->is_price_per_meter }}"
                                                            @isset($model){{ $model->estate->category_id == $category->id ? 'selected' : '' }}@endisset>
                                                            {{ $category->name }}</option>
                                                    @endforeach
                                                </select>
                                                <div class="invalid-feedback">
                                                    @error('estate.category')
                                                        {{ $errors->first('estate.category') }}
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label for="city-select"
                                                    class="form-label">{{ __('validation.attributes.city') }}</label>
                                                <select data-placeholder="اختر" name="estate[city]"
                                                    class="tom-select w-full required-field" id="city-select"
                                                    style="width:100%" data-title="المدينة">
                                                    <option value=""></option>
                                                    @foreach ($cities as $city)
                                                        <option value="{{ $city->id }}"
                                                            @isset($model){{ $model->estate->city_id == $city->id ? 'selected' : '' }}@endisset>
                                                            {{ $city->name }}</option>
                                                    @endforeach
                                                </select>
                                                <div class="invalid-feedback">
                                                    @error('estate.city')
                                                        {{ $errors->first('estate.city') }}
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="first">
                                                <label for="neighborhood-select"
                                                    class="form-label">{{ __('validation.attributes.neighborhood') }}</label>
                                                <select data-placeholder="اختر" name="estate[neighborhood]"
                                                    class="tom-select w-full required-field" id="neighborhood-select"
                                                    style="width:100%" data-title="واجهة المدينة">
                                                    <option value=""></option>
                                                </select>
                                                <div class="invalid-feedback">
                                                    @error('estate.neighborhood')
                                                        {{ $errors->first('estate.neighborhood') }}
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>رقم الصك</label>
                                                <input id="validation-form-1" type="number" name="instrument_number"
                                                    class="form-control required-field" placeholder="" min="1"
                                                    data-title="رقم الصك" style="padding-left: 12%;"
                                                    value="{{ isset($model) ? $model->instrument_number : old('instrument_number') }}"
                                                    max="10000000000000000000" required>
                                                <div class="invalid-feedback">
                                                    @error('instrument_number')
                                                        {{ $errors->first('instrument_number') }}
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label for="advertiser_relation-select" class="form-label">علاقة
                                                    المعلن</label>
                                                <select data-placeholder="اختر" name="advertiser_relation"
                                                    class="tom-select w-full required-field"
                                                    id="advertiser_relation-select" style="width:100%"
                                                    data-title="علاقة المعلن">
                                                    <option value=""></option>
                                                    <option value="owner"
                                                        {{ isset($model) ? ($model->advertiser_relation == 'owner' ? 'selected' : '') : '' }}>
                                                        مالك</option>
                                                    <option value="agent"
                                                        {{ isset($model) ? ($model->advertiser_relation == 'agent' ? 'selected' : '') : '' }}>
                                                        وكيل</option>
                                                    <option value="marketer"
                                                        {{ isset($model) ? ($model->advertiser_relation == 'marketer' ? 'selected' : '') : '' }}>
                                                        مسوق</option>
                                                </select>
                                                <div class="invalid-feedback">
                                                    @error('advertiser_relation')
                                                        {{ $errors->first('advertiser_relation') }}
                                                    @enderror
                                                </div>
                                            </div>
                                        </div> --}}


                                        {{-- license_number --}}

                                        <input type="hidden" name="is_building" id="is_building" />
                                    </div>
                                    <div class="row">

                                        <div class="col-md-6">
                                            <div class="right-account">
                                                <a href="javascript:;" class="form-wizard-previous-btn float-left">
                                                    رجوع
                                                </a>

                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group clearfix confim-info">
                                                <a href="javascript:;"
                                                    class="form-wizard-next-btn float-right">استمرار</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <fieldset class="wizard-fieldset">
                                <div class="aqar-detalis static-details-second">
                                    <h2>موصفات العقار</h2>
                                    <div class="row">
                                        <div class="col-md-6 hidden" id="bedroom-input">
                                            <div class="first">
                                                <label> {{ __('validation.attributes.bedroom') }}</label>
                                                <input id="validation-form-1" type="number" name="estate[bedroom]"
                                                    class="form-control " placeholder="" min="1" max="50"
                                                    data-title=" {{ __('validation.attributes.bedroom') }}"
                                                    value="{{ isset($model) ? $model->estate->bedroom : old('estate.bedroom') }}">
                                                <div class="invalid-feedback">
                                                    @error('estate.bedroom')
                                                        {{ $errors->first('estate.bedroom') }}
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 hidden" id="age-input">
                                            <div class="first">
                                                <label> {{ __('validation.attributes.age') }}</label>
                                                <input id="validation-form-1" type="number" name="estate[age]"
                                                    class="form-control " placeholder="" min="1" max="50"
                                                    data-title=" {{ __('validation.attributes.age') }}"
                                                    value="{{ isset($model) ? $model->estate->age : old('estate.age') }}">
                                                <div class="invalid-feedback">
                                                    @error('estate.age')
                                                        {{ $errors->first('estate.age') }}
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 hidden" id="furniture-input">
                                            <div class="first">
                                                <label> {{ __('validation.attributes.is_furniture') }}</label>
                                                <input type="hidden" name="estate[is_furniture]" value="0" />
                                                <select data-placeholder="اختر"
                                                    data-title="{{ __('validation.attributes.is_furniture') }}"
                                                    name="estate[is_furniture]" style="width: 100%"
                                                    class="tom-select w-full  custom-input">
                                                    <option value="1">مؤثثة</option>
                                                    <option value="0">غير مؤثثة</option>
                                                </select>

                                                <div class="invalid-feedback">
                                                    @error('estate.is_furniture')
                                                        {{ $errors->first('estate.is_furniture') }}
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" id="details">

                                    </div>
                                    <div class="row">

                                        <div class="col-md-6">
                                            <div class="right-account">
                                                <a href="javascript:;" class="form-wizard-previous-btn float-left">
                                                    رجوع
                                                </a>

                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group clearfix confim-info">
                                                <a href="javascript:;"
                                                    class="form-wizard-next-btn float-right">استمرار</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <fieldset class="wizard-fieldset">
                                <div class="aqar-detalis">
                                    <div class="row">
                                        <div class="col-12">
                                            <input type="hidden" id="lat" name="estate[lat]" value="24.774265" />
                                            <input type="hidden" id="long" name="estate[long]"
                                                value="46.738586" />

                                            <div class="row" style="height:400px;margin-top:5%;">
                                                <input id="pac-input" class="controls" style="width:50%" type="text"
                                                    placeholder="Search Box" />
                                                <div id="map" style="height:100%"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="right-account">
                                                <a href="javascript:;" class="form-wizard-previous-btn float-left">
                                                    رجوع
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-md-6">

                                            <div class="form-group clearfix confim-info">

                                                <a href="javascript:;"
                                                    class="form-wizard-next-btn float-right form-wizard-submit">نشر
                                                    الإعلان</a>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="modal fade" id="advertise" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <i class="fa-solid fa-check"></i>
                    <p>تم إضافة إعلانك بنجاح</p>
                </div>

            </div>
        </div>
    </div>
@endsection
@push('custom-script')
    {{-- <script src="{{ asset('front-end/js/image-viewer.js') }}"></script> --}}
    {{-- <script src="{{ asset('front-end/js/video_previewer.js') }}"></script> --}}
    @include('partials.map-scripts')
    <script>
        const validateImagesCount = () => {
            let hasError = false;
            count = 0;
            const imgUploads = document.querySelectorAll('.imgUploaders');
            for (let index = 0; index < imgUploads.length; index++) {
                if (imgUploads[index].files.length > 0) {
                    count++;
                }
            }
            count += document.querySelector('#video_uploader').files.length;
            if (count < 2 || count > 10) {
                const errorMessage = document.querySelector('#images-error-message');
                errorMessage.classList.add('d-block');
                errorMessage.innerHTML = "يجب ان يكون عدد الصور بين 2 و 10"
                hasError = true;
            }
            for (let index = 0; index < imgUploads.length; index++) {
                if (imgUploads[index].files.length > 0) {
                    if (((imgUploads[index].files[0].size / 1024) / 1024).toFixed(4) > 15) {
                        const errorMessage = document.querySelector('#images-error-message');
                        errorMessage.classList.add('d-block');
                        errorMessage.innerHTML = "يجب ان يكون حجم الصور اقل من 15 ميجا بايت"
                        hasError = true;
                    }
                }
            }


            return hasError;
        };
        const validateStaticDetails = (isSecond = false) => {
            const query = isSecond ? '.static-details-second' : '.static-details'
            const staticDetails = document.querySelectorAll(`${query} .required-field`);
            let hasError = false;

            staticDetails.forEach((detail) => {
                let errorMessage = detail.parentNode.querySelector('.invalid-feedback');
                if (detail.value === '') {
                    errorMessage.classList.add('d-block');
                    errorMessage.innerHTML = `هذا الحقل ${detail.dataset.title} مطلوب`;
                    hasError = true;
                    detail.classList.add('is-invalid');
                } else {
                    errorMessage.classList.remove('d-block');
                    detail.classList.remove('is-invalid');
                }
            });
            const lengthInputs = document.querySelectorAll(`${query} .length-field`);
            lengthInputs.forEach((input) => {
                let min = input.dataset.lengthMin;
                let max = input.dataset.lengthMax;
                let errorMessage = input.parentNode.querySelector('.invalid-feedback');
                if (input.value.length < min || input.value.length > max) {
                    errorMessage.classList.add('d-block');
                    errorMessage.innerHTML =
                        `يجب ان يكون ${input.dataset.title} اكبر من ${min} حروف واقل من ${max} حروف`;
                    hasError = true;
                    input.classList.add('is-invalid');
                } else {
                    errorMessage.classList.remove('d-block');
                    input.classList.remove('is-invalid');
                }
            });
            return hasError;
        };
        const validationMethods = {
            image: validateImagesCount,
            "static-details": validateStaticDetails,
            "static-details-second": validateStaticDetails,
            "default": () => false
        }
        // click on next button
        jQuery(".form-wizard-next-btn").click(function() {
            var parentFieldset = jQuery(this).parents(".wizard-fieldset");
            var currentActiveStep = jQuery(this)
                .parents(".form-wizard")
                .find(".form-wizard-steps .active");
            var next = jQuery(this);
            var nextWizardStep = true;
            parentFieldset.find(".wizard-required").each(function() {
                var thisValue = jQuery(this).val();

                if (thisValue == "") {
                    jQuery(this).siblings(".wizard-form-error").slideDown();
                    nextWizardStep = false;
                } else {
                    jQuery(this).siblings(".wizard-form-error").slideUp();
                }
            });
            nextWizardStep = !validationMethods[currentActiveStep[0].dataset.validation](currentActiveStep[0]
                .dataset.validation == 'static-details-second');
            if (currentActiveStep[0].dataset.validation == 'image') {
                let licenseNumber = document.getElementById('license_number').value;
                let nationalityNumber = document.getElementById('nationality_number').value;
                let nationalityType = document.getElementById('nationality_type').value;
                let token = "{{ auth()->user()->createToken('access token')->plainTextToken }}";
                let licenseData = {
                    license_number: licenseNumber,
                    nationality_number: nationalityNumber,
                    nationality_type: nationalityType
                };
                fetch('{{ route('user.ad-details') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'auth-key': token,
                    },
                    body: JSON.stringify(licenseData)
                }).then((response) => {
                    let element = document.getElementById('ad-details');

                    /*
                    {"details":[{"name":"\u0631\u0642\u0645 \u0647\u0648\u064a\u0629 \u0627\u0644\u0645\u0639\u0644\u0646","value":"7011349102"},{"name":"\u0631\u0642\u0645 \u062a\u0631\u062e\u064a\u0635 \u0627\u0644\u0625\u0639\u0644\u0627\u0646","value":"7200000895"},{"name":"\u0631\u0642\u0645 \u0635\u0643 \u0627\u0644\u0645\u0644\u0643\u064a\u0629","value":"1234567898888"},{"name":"\u0627\u0633\u0645 \u0627\u0644\u0645\u0639\u0644\u0646","value":"\u0634\u0631\u0643\u0629 \u0645\u0623\u0648\u0649 \u0627\u0644\u062d\u0644\u0648\u0644 \u0644\u0644\u062e\u062f\u0645\u0627\u062a \u0627\u0644\u0639\u0642\u0627\u0631\u064a\u0629 \u0634\u0631\u0643\u0629 \u0634\u062e\u0635 \u0648\u0627\u062d\u062f"},{"name":"\u0631\u0642\u0645 \u0627\u0644\u062a\u0648\u0627\u0635\u0644 \u0644\u0644\u0645\u0639\u0644\u0646","value":"+966554881599"},{"name":"\u0631\u0642\u0645 \u0631\u062e\u0635\u0629 \u0627\u0644\u0648\u0633\u0627\u0637\u0629 \u0648\u0627\u0644\u062a\u0633\u0648\u064a\u0642 \u0627\u0644\u0639\u0642\u0627\u0631\u064a","value":"1200000333"},{"name":"\u0645\u0633\u0627\u062d\u0629 \u0627\u0644\u0639\u0642\u0627\u0631","value":"5464"},{"name":"\u0633\u0639\u0631 \u0627\u0644\u0648\u062d\u062f\u0629\/\u0633\u0639\u0631 \u0627\u0644\u0645\u062a\u0631 \u0644\u0644\u0623\u0631\u0636","value":"120"},{"name":"\u0646\u0648\u0639 \u0627\u0644\u0639\u0642\u0627\u0631","value":"\u0627\u0631\u0636"},{"name":"\u063a\u0631\u0636 \u0627\u0644\u0625\u0639\u0644\u0627\u0646","value":"\u0625\u064a\u062c\u0627\u0631"},{"name":"\u0627\u0644\u0645\u0646\u0637\u0642\u0629\/\u0631\u0642\u0645 \u0627\u0644\u0645\u0646\u0637\u0642\u0629","value":"\u0645\u0646\u0637\u0642\u0629 \u0627\u0644\u062c\u0648\u0641"},{"name":"\u0627\u0644\u0645\u062f\u064a\u0646\u0629\/\u0631\u0642\u0645 \u0627\u0644\u0645\u062f\u064a\u0646\u0629","value":"\u0627\u0644\u0639\u064a\u0633\u0627\u0648\u064a\u0647"},{"name":"\u0627\u0644\u062d\u064a\/\u0631\u0642\u0645 \u0627\u0644\u062d\u064a","value":"\u0627\u0644\u0631\u0628\u0648\u0629"},{"name":"\u0627\u0633\u0645 \u0627\u0644\u0634\u0627\u0631\u0639","value":"\u0645\u0643\u0629"},{"name":"\u0627\u0644\u0631\u0645\u0632 \u0627\u0644\u0628\u0631\u064a\u062f\u064a","value":"99999"},{"name":"\u0631\u0642\u0645 \u0627\u0644\u0645\u0628\u0646\u0649","value":"1111"},{"name":"\u0627\u0644\u0631\u0642\u0645 \u0627\u0644\u0625\u0636\u0627\u0641\u064a","value":"1111"},{"name":"\u0627\u0644\u0627\u0644\u062a\u0632\u0627\u0645\u0627\u062a \u0639\u0644\u0649 \u0627\u0644\u0639\u0642\u0627\u0631","value":"452543857"},{"name":"\u0627\u0633\u062a\u062e\u062f\u0627\u0645 \u0627\u0644\u0639\u0642\u0627\u0631","value":"\u0633\u0643\u0646\u064a"},{"name":"\u0642\u0646\u0648\u0627\u062a \u0627\u0644\u0625\u0639\u0644\u0627\u0646","value":"\u0644\u0648\u062d\u0629 \u0627\u0639\u0644\u0627\u0646\u064a\u0629"},{"name":"\u062e\u062f\u0645\u0627\u062a \u0627\u0644\u0639\u0642\u0627\u0631","value":"\u0644\u0627\u064a\u0648\u062c\u062f \u062e\u062f\u0645\u0627\u062a"},{"name":"qr_code","value":"https:\/\/pre-prod.aqaratikom.com\/storage\/license-qr-code\/08dc1012-2d47-4e83-8c46-8099d0771a0f.png","creationDate":"08\/01\/2024","endDate":"01\/01\/2025"}]}
                    */
                    response.details.forEach((detail) => {
                        let element1 = document.createElement('div');
                        element1.classList.add('col-md-6', 'd-flex', 'justify-content-between');
                        element1.innerHTML =
                            `<label>${detail.name}</label><span>${detail.value}</span>`;
                        element.appendChild(element1);
                    })
                })

            }
            if (nextWizardStep) {
                next.parents(".wizard-fieldset").removeClass("show", "400");
                currentActiveStep
                    .removeClass("active")
                    .addClass("activated")
                    .next()
                    .addClass("active", "400");
                next.parents(".wizard-fieldset")
                    .next(".wizard-fieldset")
                    .addClass("show", "400");
                jQuery(document)
                    .find(".wizard-fieldset")
                    .each(function() {
                        if (jQuery(this).hasClass("show")) {
                            var formAtrr = jQuery(this).attr("data-tab-content");
                            jQuery(document)
                                .find(".form-wizard-steps .form-wizard-step-item")
                                .each(function() {
                                    if (
                                        jQuery(this).attr("data-attr") == formAtrr
                                    ) {
                                        jQuery(this).addClass("active");
                                        var innerWidth = jQuery(this).innerWidth();
                                        var position = jQuery(this).position();
                                        jQuery(document)
                                            .find(".form-wizard-step-move")
                                            .css({
                                                left: position.left,
                                                width: innerWidth,
                                            });
                                    } else {
                                        jQuery(this).removeClass("active");
                                    }
                                });
                        }
                    });
            }
        });
        //click on previous button
        jQuery(".form-wizard-previous-btn").click(function() {
            var counter = parseInt(jQuery(".wizard-counter").text());
            var prev = jQuery(this);
            var currentActiveStep = jQuery(this)
                .parents(".form-wizard")
                .find(".form-wizard-steps .active");
            prev.parents(".wizard-fieldset").removeClass("show", "400");
            prev.parents(".wizard-fieldset")
                .prev(".wizard-fieldset")
                .addClass("show", "400");
            currentActiveStep
                .removeClass("active")
                .prev()
                .removeClass("activated")
                .addClass("active", "400");
            jQuery(document)
                .find(".wizard-fieldset")
                .each(function() {
                    if (jQuery(this).hasClass("show")) {
                        var formAtrr = jQuery(this).attr("data-tab-content");
                        jQuery(document)
                            .find(".form-wizard-steps .form-wizard-step-item")
                            .each(function() {
                                if (jQuery(this).attr("data-attr") == formAtrr) {
                                    jQuery(this).addClass("active");
                                    var innerWidth = jQuery(this).innerWidth();
                                    var position = jQuery(this).position();
                                    jQuery(document)
                                        .find(".form-wizard-step-move")
                                        .css({
                                            left: position.left,
                                            width: innerWidth,
                                        });
                                } else {
                                    jQuery(this).removeClass("active");
                                }
                            });
                    }
                });
        });
        //click on form submit button
        jQuery(document).on(
            "click",
            ".form-wizard .form-wizard-submit",
            function() {
                document.querySelector('#submitForm').submit();
                // var parentFieldset = jQuery(this).parents(".wizard-fieldset");
                // var currentActiveStep = jQuery(this)
                //     .parents(".form-wizard")
                //     .find(".form-wizard-steps .active");
                // parentFieldset.find(".wizard-required").each(function() {
                //     var thisValue = jQuery(this).val();
                //     if (thisValue == "") {
                //         jQuery(this).siblings(".wizard-form-error").slideDown();
                //     } else {
                //         jQuery(this).siblings(".wizard-form-error").slideUp();
                //     }
                // });
            }
        );
        const citySelect = document.querySelector('#city-select');
        const categorySelect = document.querySelector('#category-select');
        const neighborhoodSelect = document.querySelector('#neighborhood-select');
        let isBuildingInput = document.getElementById('is_building');
        let ageInput = document.getElementById('age-input');
        let bedroomInput = document.getElementById('bedroom-input');
        let furnitureInput = document.getElementById('furniture-input');
        const priceContainer = document.getElementById('price')

        let label = priceContainer.querySelector('label');
        input = priceContainer.querySelector('input');
        citySelect.onchange = event => {
            let selectedOption = citySelect.selectedOptions[0];
            let cityID = parseInt(selectedOption.value);
            getCityNeighborhoods(cityID);
        }

        function getCategoryAttributes(categoryID) {
            let attributesContainer = document.getElementById('details');
            fetch(`/api/v1/category/${categoryID}/attributes`)
                .then((response) => response.json())
                .then((data) => {
                    let attributes = data.data;
                    let attributeContent = '';
                    attributesContainer.innerHTML = '';
                    attributes.forEach((attribute, index) => {
                        attributeContent = '';
                        if (attribute.type == 'number')
                            attributeContent = generateNumberInput(attribute, index);
                        if (attribute.type == "string")
                            attributeContent = generateStringInput(attribute, index);
                        if (attribute.type == 'radio')
                            attributeContent = generateRadioInput(attribute, index);
                        if (attribute.type == "select")
                            attributeContent = generateSelectInput(attribute, index);
                        attributesContainer.innerHTML += attributeContent;
                        setTimeout(() => {
                            $(".custom-input").select2({
                                placeholder: "",
                            });
                        }, 500);
                    });
                })

        }

        categorySelect.onchange = event => {
            let selectedOption = categorySelect.selectedOptions[0];
            let isBuilding = parseInt(selectedOption.dataset.check);
            let categoryID = parseInt(selectedOption.value);
            isBuildingInput.value = isBuilding;
            getCategoryAttributes(categoryID);
            checkIsBuilding(isBuilding);
            let adType = document.getElementById('type').selectedOptions[0].value;
            changePriceType(adType);
        }

        function checkIsBuilding(isBuilding) {
            if (isBuilding) {
                ageInput.classList.remove('d-none');
                bedroomInput.classList.remove('d-none');
                furnitureInput.classList.remove('d-none');
                ageInput.querySelector('input').classList.add('required-field');
                bedroomInput.querySelector('input').classList.add('required-field');
                furnitureInput.querySelector('input').classList.add('required-field');
            } else {
                ageInput.classList.add('d-none');
                bedroomInput.classList.add('d-none');
                furnitureInput.classList.add('d-none');
                ageInput.querySelector('input').classList.remove('required-field');
                bedroomInput.querySelector('input').classList.remove('required-field');
                furnitureInput.querySelector('input').classList.remove('required-field');
            }
        }

        function getCityNeighborhoods(cityID) {
            fetch(`/api/v1/city/${cityID}/neighborhood`)
                .then((response) => response.json())
                .then((data) => {
                    let attributes = data.data;
                    let options = '<option></option>';
                    attributes.forEach((attribute, index) => {
                        options += `<option value="${attribute.id}">${attribute.name}</option>`;
                    });
                    neighborhoodSelect.innerHTML = options;
                })

        }

        function generateRadioInput(attribute, index) {
            let options = "";
            attribute.values.forEach((value) => {
                options += `<option value="${value.id}">${value.name}</option>`;
            });
            return `<div class="col-md-6">
                <div class="first">
                        <label for="city-select" class="form-label">${attribute.name}</label>
                        <input type="hidden" name="details[${index}][attribute]" value="${attribute.id}" />
                        <select data-placeholder="اختر" data-title="${attribute.name}" name="details[${index}][value]" style="width: 100%"
                            class="tom-select w-full required-field custom-input"> ${options} </select>
                 <div class="invalid-feedback"></div>
                            </div>
                    </div>`;
        }

        function generateStringInput(attribute, index) {

            return `<div class="col-md-6">
                <div class="first">
                        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                            ${attribute.name}
                        </label>
                        <input type="hidden" name="details[${index}][attribute]" value="${attribute.id}" />
                        <input id="validation-form-1" data-length-min="3" data-length-max="120" data-title="${attribute.name}"
                        type="text" name="details[${index}][value]" class="form-control required-field length-field"
                            placeholder=""  required>
                             <div class="invalid-feedback"></div>
                    </div>
                    </div>
                    `;
        }

        function generateSelectInput(attribute, index) {
            let options = "";
            attribute.values.forEach((value) => {
                options += `<option value="${value.id}">${value.name}</option>`;
            });
            return `<div class="col-md-6">
                 <div class="first">
                        <label for="city-select" class="form-label">${attribute.name}</label>
                        <input type="hidden" name="details[${index}][attribute]" value="${attribute.id}" />
                        <select data-placeholder="اختر" name="details[${index}][value]" style="width: 100%"
                            class="tom-select w-full required-field custom-input" data-title="${attribute.name}"> ${options} </select>
                        <div class="invalid-feedback"></div>
                            </div>
                    </div>`;
        }

        function generateNumberInput(attribute, index) {
            return `<div class="col-md-6">
                 <div class="first">
                        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                            ${attribute.name}
                        </label>
                        <input type="hidden" name="details[${index}][attribute]" value="${attribute.id}" />
                        <input id="validation-form-1" type="number" name="details[${index}][value]" class="form-control required-field" data-title="${attribute.name}"
                            placeholder="" min="1" max="50" required>
                    <div class="invalid-feedback"></div>
                            </div>
                            </div>
                    `;
        }


        function changePriceType(type) {
            let isPricePerMeter = categorySelect.selectedOptions[0].dataset.isPrice;
            if (type == 'sell' && isPricePerMeter == '1') {
                label.innerText = "سعر المتر";
                input.dataset.title = "سعر المتر";

            } else {
                label.innerText = "السعر";
                input.dataset.title = "السعر";
            }
        }
        const openImageUploader = (index) => {
            document.getElementById(`image-uploader-${index}`).click();

        }
        const changeBackground = (input, index) => {
            const reader = new FileReader();
            reader.onload = (e) => {
                let imgThumb = document.getElementById(`img-thumb-${index}`);
                document.querySelector(`#img-thumb-${index} img`).classList.add('hidden');
                imgThumb.style.backgroundImage = `url(${e.target.result})`;
                imgThumb.style.backgroundSize = 'cover';
                imgThumb.style.backgroundPosition = 'center';
                imgThumb.style.backgroundRepeat = 'no-repeat';
                imgThumb.style.backgroundColor = 'transparent';
                document.getElementById(`btnRemove-${index}`).classList.remove('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
        const deleteImage = (index) => {
            let imgThumb = document.getElementById(`img-thumb-${index}`);
            imgThumb.style.backgroundImage = '';
            imgThumb.style.backgroundColor = 'rgb(208, 208, 208)';
            document.getElementById(`btnRemove-${index}`).classList.add('hidden');
            document.querySelector(`#img-thumb-${index} img`).classList.remove('hidden');
            document.getElementById(`image-uploader-${index}`).value = '';
        }
        const openVideoUploader = () => {
            document.getElementById('video_uploader').click();
        }
        const changeVideoBackground = (input) => {
            console.log(input);
            const reader = new FileReader();
            reader.onload = (e) => {
                let video = document.getElementById('video');
                video.src = e.target.result;
                video.classList.remove('hidden');
                video.classList.add('d-block');
                document.querySelector(`#video-uploader img`).classList.add('hidden');
                document.getElementById('btnRemove').classList.remove('hidden');
                document.getElementById('video-uploader').style.backgroundColor = 'transparent';
            }

            reader.readAsDataURL(input.files[0]);
        }
        const deleteVideo = () => {
            let video = document.getElementById('video');
            video.src = '';
            video.classList.add('hidden');
            video.classList.remove('d-block');
            document.querySelector(`#video-uploader img`).classList.remove('hidden');
            document.getElementById('btnRemove').classList.add('hidden');
            document.getElementById('video-uploader').style.backgroundColor = 'rgb(208, 208, 208)';
        }
    </script>
@endpush
