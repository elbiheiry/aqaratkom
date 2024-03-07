@extends('front-end.main')
@push('custom-style')
    <style>
        .form-wizard .form-control {
            padding-left: 15px;
        }
    </style>
@endpush
@section('content')
    <section class="wizard-section">
        <div class="container">
            <div class="row no-gutters">
                <div class="col-md-12">
                    <div class="form-wizard">
                        <form action="{{ route('front.ad.update', ['ad' => $ad->uuid]) }}" id="submitForm" method="post"
                            role="form" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="form-wizard-header">
                                <ul class="list-unstyled form-wizard-steps clearfix">

                                    <li class="active" data-validation="default">
                                        <span>1</span>
                                        <h1>معلومات الاعلان</h1>
                                    </li>
                                    <li data-validation="image">
                                        <span>2</span>
                                        <h1>صور العقار</h1>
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

                            <fieldset class="wizard-fieldset show">
                                <div class="aqar-detalis">
                                    <h2>معلومات الاعلان</h2>
                                    <div class="row">
                                        <div class="col-12 row" id="ad-details">
                                            <div class="col-12">
                                                <p class="head-title">معلومات الإعلان في الهيئة العامة للعقار</p>
                                            </div>
                                            @foreach ($newDetails as $key => $detail)
                                                @if ($detail['name'] != 'qr_code')
                                                    @if ($key % 2 == 0)
                                                        <div class="col-12 row details-row">
                                                    @endif
                                                    <div class="col-md-6 d-flex justify-content-between">
                                                        <label>{{ $detail['name'] }}</label><span>{{ $detail['value'] }}</span>
                                                    </div>
                                                    @if ($key % 2 == 1 || $key == count($newDetails) - 2)
                                        </div>
                                        @endif
                                        @endif
                                        @endforeach
                                        <div class="col-12 row details-row justify-content-center"><img
                                                src="{{ end($newDetails)['value'] }}" style="width: 100px;"></div>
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
                        <div class="aqar-detalis">
                            <h2>صور العقار</h2>
                            <div id="form-upload">
                                <div class="form-group">
                                    <label for="" style="padding-bottom: 20px;">اختار صور عقارك</label>
                                    {{-- <input type="file" class="form-control" name="media[]" multiple
                                                id="upload-img" accept="image/*" /> --}}
                                </div>
                                <div class=" row ">
                                    @php$mediaCount = $ad->estate->images->count();

                                                                                                                                                                                                                        @endphp ?> ?> ?> ?> ?>
                                    @foreach ($ad->estate->images as $key => $image)
                                        <div class=" img-thumb col-md-4 col-12 col-lg-2 relative"
                                            style="background-image: url('{{ $image->formatted_url }}');background-size: cover;background-position: center;background-repeat: no-repeat;background-color: transparent;"
                                            id="img-thumb-{{ $key }}">

                                            <span class="text-danger top-1 absolute left-1  btnRemove"
                                                onclick="deleteImage({{ $key }})"
                                                id="btnRemove-{{ $key }}">X</span>
                                            <div class="img-wrapper" onclick="openImageUploader({{ $key }})">
                                                <img style="margin: 0 50%;" class="hidden"
                                                    src="{{ asset('front-end/images/image_uploader.svg') }}" />
                                            </div>
                                            <input type="file" id="image-uploader-{{ $key }}" accept="image/*"
                                                name="media[]" class="form-control imgUploaders"
                                                onchange="changeBackground(this, {{ $key }})"
                                                style="display: none;" />
                                        </div>
                                    @endforeach
                                    @for ($i = 0 + $mediaCount; $i < 9; $i++)
                                        <div class=" img-thumb col-md-4 col-12 col-lg-2 relative"
                                            id="img-thumb-{{ $i }}">

                                            <span class="text-danger top-1 absolute left-1 hidden btnRemove"
                                                onclick="deleteImage({{ $i }})"
                                                id="btnRemove-{{ $i }}">X</span>
                                            <div class="img-wrapper" onclick="openImageUploader({{ $i }})">
                                                <img style="margin: 0 50%;"
                                                    src="{{ asset('front-end/images/image_uploader.svg') }}" />
                                            </div>
                                            <input type="file" id="image-uploader-{{ $i }}" accept="image/*"
                                                name="media[]" class="form-control imgUploaders"
                                                onchange="changeBackground(this, {{ $i }})"
                                                style="display: none;" />
                                        </div>
                                    @endfor

                                </div>
                                <div class="adding-video">
                                    <h2>إضافة فيديو</h2>
                                    @if ($ad->estate->video)
                                        <div class="video-uploader relative" id="video-uploader">
                                            <span class="text-danger top-1 absolute left-1  btnRemove"
                                                onclick="deleteVideo()" id="btnRemove">X</span>
                                            <div class="img-wrapper" onclick="openVideoUploader()">
                                                <img style="margin: 0px 55%;" class="hidden"
                                                    src="{{ asset('front-end/images/video_uploader.svg') }}" />

                                                <video id="video" width="100%" class=""
                                                    src="{{ $ad->estate->video->formatted_url }}"
                                                    style="margin-top:50px;max-width: 50rem;width: 50rem;height: 100%;display: block;"
                                                    controls></video>
                                            </div>
                                        </div>
                                        <input id="video_uploader" class="form-control hidden" type="file"
                                            accept="video/mp4" name="media[]" onchange="changeVideoBackground(this)">
                                    @else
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
                                    @endif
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
                        <div class="aqar-detalis static-details-second">
                            <h2>تفاصيل العقار</h2>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="first">
                                        <label>العنوان</label>
                                        <input id="validation-form-1" type="text" name="title"
                                            class="form-control  @error('title') is-invalid @enderror required-field length-field"
                                            data-title="عنوان للاعلان" data-length-min="3" data-length-max="50"
                                            placeholder="" minlength="3" maxlength="50"
                                            value="{{ isset($model) ? $model->estate->title : old('title') }}" required
                                            placeholder="الرجاء كتابة عنوان مختصر للعقار">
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
                                            style="padding-left: 12%;" data-title="السعر" placeholder="" min="1"
                                            value="{{ isset($model) ? $model->price : old('price') }}" max="100000000000"
                                            required>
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
                                            data-title="الوصف" placeholder="" data-length-min="3" data-length-max="2000" required>{{ isset($model) ? $model->estate->description : old('description') }}</textarea>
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
                                            <a href="javascript:;" class="form-wizard-next-btn float-right">استمرار</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset class="wizard-fieldset">
                        <div class="aqar-detalis">
                            <div class="row">
                                <div class="col-12">
                                    <input type="hidden" id="lat" name="lat"
                                        value="{{ $ad->estate->lat }}" />
                                    <input type="hidden" id="long" name="lng"
                                        value="{{ $ad->estate->long }}" />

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

                    <fieldset class="wizard-fieldset show">
                        <div class="aqar-detalis">
                            <h2>صور العقار</h2>
                            <div id="form-upload">
                                <div class="form-group">
                                    <label for="" style="padding-bottom: 20px;">اختار صور عقارك</label>
                                    <input type="file" class="form-control" name="media[]" multiple id="upload-img"
                                        accept="image/*" />
                                </div>
                                <div class="img-thumbs" id="img-preview">
                                    @foreach ($ad->estate->media as $media)
                                        @if ($media->type == 'image')
                                            <div class="wrapper-thumb" data-id="{{ $media->uuid }}">
                                                <img src="{{ $media->formattedUrl }}" class="img-preview-thumb">
                                                <span class="remove-btn">x</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                                <div class="adding-video">
                                    <h2>إضافة فيديو</h2>
                                    @forelse ($ad->estate->media->where('type','video') as $video)
                                        <video id="video" controls src="{{ $media->formattedUrl }}"></video>
                                    @empty
                                        <input id="video_uploader" class="form-control" type="file"
                                            accept="video/mp4" name="media[]">
                                        <video id="video" controls></video>
                                    @endforelse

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
                    <p>تم تعديل إعلانك بنجاح</p>
                </div>

            </div>
        </div>
    </div>
@endsection
@push('custom-script')
    <script src="{{ asset('front-end/js/image-viewer.js') }}"></script>
    <script src="{{ asset('front-end/js/video_previewer.js') }}"></script>
    @include('partials.map-scripts')
    <script>
        $(".custom-input").select2({
            placeholder: "",
        });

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
