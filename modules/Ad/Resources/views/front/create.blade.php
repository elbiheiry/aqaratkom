@extends('front-end.main')

@section('content')
    <section class="wizard-section">
        <div class="container">
            <div class="row no-gutters">
                <div class="col-md-12">
                    <div class="form-wizard">
                        <form action="" method="post" role="form">
                            <div class="form-wizard-header">
                                <ul class="list-unstyled form-wizard-steps clearfix">
                                    <li class="active">
                                        <span>1</span>
                                        <h1>صور العقار</h1>
                                    </li>
                                    <li>
                                        <span>2</span>
                                        <h1>تفاصيل العقار</h1>
                                    </li>
                                    <li>
                                        <span>3</span>
                                        <h1>مواصفات العقار</h1>
                                    </li>
                                    <li>
                                        <span>4</span>
                                        <h1>عنوان العقار</h1>
                                    </li>
                                </ul>
                            </div>
                            <fieldset class="wizard-fieldset show">
                                <div class="aqar-detalis">
                                    <h2>صور العقار</h2>
                                    <div id="form-upload">
                                        <div class="form-group">
                                            <label for="" style="padding-bottom: 20px;">اختار صور عقارك</label>
                                            <input type="file" class="form-control" name="media[]" multiple
                                                id="upload-img" />
                                        </div>
                                        <div class="img-thumbs img-thumbs-hidden" id="img-preview"></div>

                                    </div>
                                    <div class="row">
                                        <div class="form-group clearfix  confim-info"><a href="javascript:;"
                                                class="form-wizard-next-btn float-right">
                                                استمرار
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <fieldset class="wizard-fieldset">
                                <div class="aqar-detalis">
                                    <h2>تفاصيل العقار</h2>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>العنوان للاعلان</label>
                                                <input id="validation-form-1" type="text" name="estate[title]"
                                                    class="form-control  @error('estate.title') is-invalid @enderror"
                                                    placeholder="" minlength="3" maxlength="120"
                                                    value="{{ isset($model) ? $model->estate->title : old('estate.title') }}"
                                                    required placeholder="الرجاء كتابة عنوان مختصر للعقار">
                                                @error('estate.title')
                                                    <div class="invalid-feedback">
                                                        {{ $errors->first('estate.title') }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>عنوان العقار</label>
                                                <input id="validation-form-1" type="text" name="estate[address]"
                                                    class="form-control  @error('estate.title') is-invalid @enderror"
                                                    placeholder="" minlength="3" maxlength="120"
                                                    value="{{ isset($model) ? $model->estate->address : old('estate.address') }}"
                                                    required>
                                                @error('estate.address')
                                                    <div class="invalid-feedback">
                                                        {{ $errors->first('estate.address') }}</div>
                                                @enderror

                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>السعر</label>
                                                <input id="validation-form-1" type="number" name="price"
                                                    class="form-control  @error('price')is-invalid @enderror" placeholder=""
                                                    min="1"
                                                    value="{{ isset($model) ? $model->price : old('price') }}" required>
                                                <span class="define">ر .س</span>

                                                @error('price')
                                                    <div class="invalid-feedback">{{ $errors->first('price') }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>نوع الاعلان</label>
                                                <select data-placeholder="اختر" name="type" class="tom-select w-full"
                                                    id="type" required>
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
                                                @error('type')
                                                    <div class="invalid-feedback">{{ $errors->first('type') }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>المساحة</label>
                                                <input id="validation-form-1" type="number" name="estate[area]"
                                                    class="form-control" placeholder="" min="1"
                                                    value="{{ isset($model) ? $model->estate->area : old('estate.area') }}"
                                                    required>
                                                @error('estate.area')
                                                    <div class="invalid-feedback">
                                                        {{ $errors->first('estate.area') }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>الوصف</label>
                                                <textarea id="update-profile-form-5" name="estate[description]" class="form-control" placeholder="" required>{{ isset($model) ? $model->estate->description : old('estate.description') }}</textarea>
                                                @error('estate.description')
                                                    <div class="invalid-feedback">
                                                        {{ $errors->first('estate.description') }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="category-select"
                                                class="form-label">{{ __('validation.attributes.category') }}</label>
                                            <select data-placeholder="اختر" name="estate[category]"
                                                class="tom-select w-full" id="category-select">
                                                <option value=""></option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}"
                                                        data-check="{{ $category->is_building }}"
                                                        @isset($model){{ $model->estate->category_id == $category->id ? 'selected' : '' }}@endisset>
                                                        {{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('estate.category')
                                                <div class="invalid-feedback">
                                                    {{ $errors->first('estate.category') }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label for="city-select"
                                                class="form-label">{{ __('validation.attributes.city') }}</label>
                                            <select data-placeholder="اختر" name="estate[city]" class="tom-select w-full"
                                                id="city-select">
                                                <option value=""></option>
                                                @foreach ($cities as $city)
                                                    <option value="{{ $city->id }}"
                                                        @isset($model){{ $model->estate->city_id == $city->id ? 'selected' : '' }}@endisset>
                                                        {{ $city->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('estate.city')
                                                <div class="invalid-feedback">
                                                    {{ $errors->first('estate.city') }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 hidden" id="neighborhood">

                                        </div>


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
                                <div class="aqar-detalis">
                                    <h2>موصفات العقار</h2>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>مساحة الشارع</label>
                                                <input type="text" placeholder="315" class="form-control">
                                                <span class="define">متر مربع</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>عدد دورات المياه</label>
                                                <select id="water" class="js-states" style="width: 100% !important;">
                                                    <option></option>
                                                    <option>1</option>
                                                    <option>2</option>
                                                    <option>3</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>الواجهة</label>
                                                <select id="direction2" class="js-states"
                                                    style="width: 100% !important;">
                                                    <option></option>
                                                    <option>شمال</option>
                                                    <option>جنوب</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>غرف سائق</label>
                                                <select id="driver" class="js-states" style="width: 100% !important;">
                                                    <option></option>
                                                    <option>نعم</option>
                                                    <option>لا</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>عدد الغرف</label>
                                                <select id="roomNum" class="js-states" style="width: 100% !important;">
                                                    <option></option>
                                                    <option>1</option>
                                                    <option>2</option>
                                                    <option>3</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>مطبخ</label>
                                                <select id="kitchen" class="js-states" style="width: 100% !important;">
                                                    <option></option>
                                                    <option>نعم</option>
                                                    <option>لا</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>عدد الصالات</label>
                                                <select id="salat" class="js-states" style="width: 100% !important;">
                                                    <option></option>
                                                    <option>1</option>
                                                    <option>2</option>
                                                    <option>3</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>مدخل سيارة</label>
                                                <select id="enterance" class="js-states" style="width: 100% !important;">
                                                    <option></option>
                                                    <option>نعم</option>
                                                    <option>لا</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>التأثيث</label>
                                                <select id="furniture" class="js-states" style="width: 100% !important;">
                                                    <option></option>
                                                    <option>جاهز</option>
                                                    <option>عموله</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="first">
                                                <label>مصعد</label>
                                                <select id="elevator" class="js-states" style="width: 100% !important;">
                                                    <option></option>
                                                    <option>نعم</option>
                                                    <option>لا</option>

                                                </select>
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

                                        <div class="col-md-6">
                                            <div class="right-account">
                                                <a href="javascript:;" class="form-wizard-previous-btn float-left">
                                                    رجوع
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-md-6">

                                            <div class="form-group clearfix confim-info">

                                                <a href="javascript:;" class="form-wizard-next-btn float-right"
                                                    data-bs-toggle="modal" data-bs-target="#advertise">نشر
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
@endsection
