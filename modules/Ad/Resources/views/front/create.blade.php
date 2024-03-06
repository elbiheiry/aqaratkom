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

        .details-row {
            color: #000;
            padding: 5px 10px;
        }

        .details-row:nth-child(2n) {
            background-color: ##00000052;
        }

        .details-row:nth-child(2n+1) {
            background-color: #FAFAFA;
        }

        .head-title {
            color: #fff;
            text-align: center;
            padding: 10px 0;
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
                                        <h1>معلومات الاعلان</h1>
                                    </li>
                                    <li data-validation="static-details-second">
                                        <span>3</span>
                                        <h1>تفاصيل العقار</h1>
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
                                    <h2>معلومات الاعلان</h2>
                                    <div class="row">
                                        {{-- <div class="col-md-6">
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
                                        </div> --}}
                                        <div class="col-12 row" id="ad-details">
                                            <div class="col-12">
                                                <p class="head-title">معلومات الإعلان في الهيئة العامة للعقار</p>
                                            </div>

                                        </div>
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
                                                <a href="javascript:;" class="form-wizard-next-btn float-right">استمرار</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <fieldset class="wizard-fieldset">
                                <div class="aqar-detalis static-details-second">
                                    <h2>تفاصيل العقار</h2>
                                    <div class="col-md-6">
                                        <div class="first">
                                            <label>العنوان</label>
                                            <input id="validation-form-1" type="text" name="title"
                                                class="form-control  @error('estate.title') is-invalid @enderror required-field length-field"
                                                data-title="عنوان للاعلان" data-length-min="3" data-length-max="50"
                                                placeholder="" minlength="3" maxlength="50"
                                                value="{{ isset($model) ? $model->estate->title : old('title') }}"
                                                required placeholder="الرجاء كتابة عنوان مختصر للعقار">
                                            <div class="invalid-feedback">
                                                @error('title')
                                                    {{ $errors->first('title') }}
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
                                                min="1" value="{{ isset($model) ? $model->price : old('price') }}"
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
                                    <div class="col-md-12">
                                        <div class="first">
                                            <label>وصف العقار</label>
                                            <textarea id="update-profile-form-5" name="description" class="form-control required-field length-field"
                                                data-title="الوصف" placeholder="" data-length-min="3" data-length-max="2000" required>{{ isset($model) ? $model->estate->description : old('estate.description') }}</textarea>
                                            <div class="invalid-feedback">
                                                @error('description')
                                                    {{ $errors->first('description') }}
                                                @enderror
                                            </div>

                                        </div>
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
            "static-details-second": validateStaticDetails,
            // "static-details-second": validateStaticDetails,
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
                        return response.json();
                    })
                    .then((response) => {
                        let element = document.getElementById('ad-details');

                        // Loop through details and group every two details in the same row
                        for (let i = 0; i < response.details.length; i += 2) {
                            if (response.details[i].name != 'qr_code') {
                                let mainElement = document.createElement('div');
                                mainElement.classList.add('col-12', 'row', 'details-row');

                                for (let j = i; j < Math.min(i + 2, response.details.length); j++) {
                                    let detail = response.details[j];

                                    if (detail.name != 'qr_code') {
                                        let element1 = document.createElement('div');
                                        element1.classList.add('col-md-6', 'd-flex', 'justify-content-between');
                                        element1.innerHTML =
                                            `<label>${detail.name}</label><span>${detail.value}</span>`;
                                        mainElement.appendChild(element1);
                                    }
                                }

                                element.appendChild(mainElement);
                            }
                        }
                        //get qr_code
                        let qrCode = response.details.find(detail => detail.name == 'qr_code');
                        if (qrCode) {
                            let qrCodeElement = document.createElement('div');
                            qrCodeElement.classList.add('col-12', 'row', 'details-row');
                            qrCodeElement.innerHTML =
                                `<img src="${qrCode.value}" style="width: 100px; height: 100px;">`;
                            element.appendChild(qrCodeElement);
                        }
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
        // const citySelect = document.querySelector('#city-select');
        // const categorySelect = document.querySelector('#category-select');
        // const neighborhoodSelect = document.querySelector('#neighborhood-select');
        // let isBuildingInput = document.getElementById('is_building');
        // let ageInput = document.getElementById('age-input');
        // let bedroomInput = document.getElementById('bedroom-input');
        // let furnitureInput = document.getElementById('furniture-input');
        // const priceContainer = document.getElementById('price')

        // let label = priceContainer.querySelector('label');
        // input = priceContainer.querySelector('input');
        // citySelect.onchange = event => {
        //     let selectedOption = citySelect.selectedOptions[0];
        //     let cityID = parseInt(selectedOption.value);
        //     getCityNeighborhoods(cityID);
        // }

        // function getCategoryAttributes(categoryID) {
        //     let attributesContainer = document.getElementById('details');
        //     fetch(`/api/v1/category/${categoryID}/attributes`)
        //         .then((response) => response.json())
        //         .then((data) => {
        //             let attributes = data.data;
        //             let attributeContent = '';
        //             attributesContainer.innerHTML = '';
        //             attributes.forEach((attribute, index) => {
        //                 attributeContent = '';
        //                 if (attribute.type == 'number')
        //                     attributeContent = generateNumberInput(attribute, index);
        //                 if (attribute.type == "string")
        //                     attributeContent = generateStringInput(attribute, index);
        //                 if (attribute.type == 'radio')
        //                     attributeContent = generateRadioInput(attribute, index);
        //                 if (attribute.type == "select")
        //                     attributeContent = generateSelectInput(attribute, index);
        //                 attributesContainer.innerHTML += attributeContent;
        //                 setTimeout(() => {
        //                     $(".custom-input").select2({
        //                         placeholder: "",
        //                     });
        //                 }, 500);
        //             });
        //         })

        // }

        // categorySelect.onchange = event => {
        //     let selectedOption = categorySelect.selectedOptions[0];
        //     let isBuilding = parseInt(selectedOption.dataset.check);
        //     let categoryID = parseInt(selectedOption.value);
        //     isBuildingInput.value = isBuilding;
        //     getCategoryAttributes(categoryID);
        //     checkIsBuilding(isBuilding);
        //     let adType = document.getElementById('type').selectedOptions[0].value;
        //     changePriceType(adType);
        // }

        // function checkIsBuilding(isBuilding) {
        //     if (isBuilding) {
        //         ageInput.classList.remove('d-none');
        //         bedroomInput.classList.remove('d-none');
        //         furnitureInput.classList.remove('d-none');
        //         ageInput.querySelector('input').classList.add('required-field');
        //         bedroomInput.querySelector('input').classList.add('required-field');
        //         furnitureInput.querySelector('input').classList.add('required-field');
        //     } else {
        //         ageInput.classList.add('d-none');
        //         bedroomInput.classList.add('d-none');
        //         furnitureInput.classList.add('d-none');
        //         ageInput.querySelector('input').classList.remove('required-field');
        //         bedroomInput.querySelector('input').classList.remove('required-field');
        //         furnitureInput.querySelector('input').classList.remove('required-field');
        //     }
        // }

        // function getCityNeighborhoods(cityID) {
        //     fetch(`/api/v1/city/${cityID}/neighborhood`)
        //         .then((response) => response.json())
        //         .then((data) => {
        //             let attributes = data.data;
        //             let options = '<option></option>';
        //             attributes.forEach((attribute, index) => {
        //                 options += `<option value="${attribute.id}">${attribute.name}</option>`;
        //             });
        //             neighborhoodSelect.innerHTML = options;
        //         })

        // }

        // function generateRadioInput(attribute, index) {
        //     let options = "";
        //     attribute.values.forEach((value) => {
        //         options += `<option value="${value.id}">${value.name}</option>`;
        //     });
        //     return `<div class="col-md-6">
    //         <div class="first">
    //                 <label for="city-select" class="form-label">${attribute.name}</label>
    //                 <input type="hidden" name="details[${index}][attribute]" value="${attribute.id}" />
    //                 <select data-placeholder="اختر" data-title="${attribute.name}" name="details[${index}][value]" style="width: 100%"
    //                     class="tom-select w-full required-field custom-input"> ${options} </select>
    //          <div class="invalid-feedback"></div>
    //                     </div>
    //             </div>`;
        // }

        // function generateStringInput(attribute, index) {

        //     return `<div class="col-md-6">
    //         <div class="first">
    //                 <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
    //                     ${attribute.name}
    //                 </label>
    //                 <input type="hidden" name="details[${index}][attribute]" value="${attribute.id}" />
    //                 <input id="validation-form-1" data-length-min="3" data-length-max="120" data-title="${attribute.name}"
    //                 type="text" name="details[${index}][value]" class="form-control required-field length-field"
    //                     placeholder=""  required>
    //                      <div class="invalid-feedback"></div>
    //             </div>
    //             </div>
    //             `;
        // }

        // function generateSelectInput(attribute, index) {
        //     let options = "";
        //     attribute.values.forEach((value) => {
        //         options += `<option value="${value.id}">${value.name}</option>`;
        //     });
        //     return `<div class="col-md-6">
    //          <div class="first">
    //                 <label for="city-select" class="form-label">${attribute.name}</label>
    //                 <input type="hidden" name="details[${index}][attribute]" value="${attribute.id}" />
    //                 <select data-placeholder="اختر" name="details[${index}][value]" style="width: 100%"
    //                     class="tom-select w-full required-field custom-input" data-title="${attribute.name}"> ${options} </select>
    //                 <div class="invalid-feedback"></div>
    //                     </div>
    //             </div>`;
        // }

        // function generateNumberInput(attribute, index) {
        //     return `<div class="col-md-6">
    //          <div class="first">
    //                 <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
    //                     ${attribute.name}
    //                 </label>
    //                 <input type="hidden" name="details[${index}][attribute]" value="${attribute.id}" />
    //                 <input id="validation-form-1" type="number" name="details[${index}][value]" class="form-control required-field" data-title="${attribute.name}"
    //                     placeholder="" min="1" max="50" required>
    //             <div class="invalid-feedback"></div>
    //                     </div>
    //                     </div>
    //             `;
        // }


        // function changePriceType(type) {
        //     let isPricePerMeter = categorySelect.selectedOptions[0].dataset.isPrice;
        //     if (type == 'sell' && isPricePerMeter == '1') {
        //         label.innerText = "سعر المتر";
        //         input.dataset.title = "سعر المتر";

        //     } else {
        //         label.innerText = "السعر";
        //         input.dataset.title = "السعر";
        //     }
        // }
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
