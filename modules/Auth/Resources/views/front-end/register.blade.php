@extends('front-end.main')
@push('custom-style')
    <style>
        .register .parent .fill-data button[type="button"] {
            border-radius: 15px;
            height: 70px;
            width: 100%;
            background-color: var(--primary-color);
            color: #fff;
            border: 1px solid var(--primary-color);
        }
    </style>
@endpush
@section('content')
    <section class="register">
        <div class="parent d-flex">
            <div class="fill-data {{ $errors->count() ? 'd-none' : '' }}" id="phone-form">
                <div class="enroll">
                    <h2 class="title">
                        التسجيل
                    </h2>
                    <p class="sub-title">
                        الرجاء ادخال رقم الجوال
                    </p>
                    {{-- <form method="post" action="{{ route('front.forget-password.store') }}"> --}}

                    <div class="first" style="margin-bottom: 50px;">
                        <input type="tel" placeholder="" id="phone" class="form-control "
                            pattern="5(5|0|3|6|4|9|1|8|7)([0-9]{7})" />
                        <i class="fa-solid fa-phone-volume"></i>
                        <p class="country">
                            +966
                            <img src="{{ asset('front-end/images/flag.png') }}" />
                        </p>
                        <div class="invalid-feedback">
                        </div>
                    </div>

                    <div class="first" style="margin-bottom: 50px;">
                        <input type="submit" value="ارسال" onclick="sendCode()" class="form-control" />
                    </div>
                    {{-- </form> --}}
                    <p class="haveAccount">
                        لديك حساب ؟
                        <a href="{{ route('front.login') }}">سجل دخول الأن</a>
                    </p>
                </div>
            </div>
            <div class="fill-data d-none" id="otpForm">
                <div class="enroll">
                    <h2 class="title">التحقق من رقم الجوال</h2>
                    <p class="sub-title">
                        ادخل الرمز المرسل علي جوالك للاستمرار
                    </p>
                    <form onsubmit="event.preventDefault(); return false;" method="post" action="">
                        <div class="number-verification d-flex justify-content-between flex-row-reverse">
                            <input type="tel" class="codeNumber" maxlength="1" pattern="[0-9]" tabindex="0" />
                            <input type="tel" class="codeNumber" maxlength="1" pattern="[0-9]" tabindex="1" />
                            <input type="tel" class="codeNumber" maxlength="1" pattern="[0-9]" tabindex="2" />
                            <input type="tel" class="codeNumber" maxlength="1" pattern="[0-9]" tabindex="3" />
                            <input type="tel" class="codeNumber" maxlength="1" pattern="[0-9]" tabindex="3" />
                            <input type="tel" class="codeNumber" maxlength="1" pattern="[0-9]" tabindex="3" />

                        </div>

                        <div class="invalid-feedback" id="code-error-message">
                        </div>

                        @csrf

                        <div class="first" style="margin-bottom: 50px;">
                            <button type="button" id="submitButton" onclick="showForm()"
                                class="form-control verify-btn">رمز
                                التحقق</button>
                        </div>
                        <p class="haveAccount" id="timer-code">
                            يرجي انتظار 30 ثواني لاستلام رمز التحقق
                        </p>
                        <button class="btn btn-primary verify-btn" id="sendBtn" onclick="sendCode()" disabled>ارسال الكود
                            مره
                            اخرى</button>
                    </form>
                </div>
            </div>
            <div class="fill-data register-new d-none" id="accountType">
                <div class="enroll">
                    <h2>اختر نوع الحساب</h2>
                    <p>اختر نوع حسابك لدي منصات عقاراتكم</p>
                    <div class="choise">
                        <input type="radio" name="account_type" id="client" value="customer" checked />
                        <label for="client">باحث عن عقار</label>
                    </div>
                    <div class="choise">
                        <input type="radio" name="account_type" id="owner" value="owner" />
                        <label for="owner">مالك عقار</label>
                    </div>
                    <div class="choise">
                        <input type="radio" name="account_type" id="marketer" value="marketer" />
                        <label for="marketer">مسوق عقاري</label>
                    </div>
                    <div class="choise">
                        <input type="radio" name="account_type" id="company" value="company" />
                        <label for="company">شركة عقارية</label>
                    </div>
                    <div class="first">
                        <button type="button" onclick="chooseAccountType()">التالي</button>
                    </div>
                </div>
            </div>
            <div class="fill-data register-new  {{ $errors->count() ? '' : 'd-none' }}" id="account">
                <div class="enroll">
                    <div id="option1-fields"
                        style=" {{ $errors->count() && request('type') == 'customer' ? '' : 'display: none' }}">
                        <form method="post" action="#" onsubmit="event.preventDefault();submitForm();"
                            id="customer-form" enctype="multipart/form-data">
                            @csrf
                            <!-- Option 1 fields -->
                            <div class="first">
                                <label class="parent d-flex">
                                    <input type="file" name="profile" style="display: none;"
                                        onchange="previewImage(event,'customer')" accept="image/*">
                                    <div class="photo">
                                        <img id="customer-preview" src="{{ asset('front-end/images/icons/person.png') }}">
                                    </div>
                                    <div class="info">
                                        <h2>قم بإضافة صورة لك</h2>
                                        <p>الصورة أقل من 2 ميجا بايت</p>
                                    </div>
                                </label>
                            </div>
                            <div class="first">
                                <label for="fullname">الإسم بالكامل</label>
                                <input type="text" placeholder="اكتب الإسم بالكامل هنا" value="{{ old('name') }}"
                                    id="fullname" name="name" class="form-control" />
                                <i class="fa-regular fa-user"></i>
                                <div class="invalid-feedback" id="name-error-message">
                                    @error('name')
                                        {{ $errors->first('name') }}
                                    @enderror
                                </div>
                            </div>
                            <div class="first">
                                <label for="phone">رقم الجوال</label>
                                <input type="text" class="phone-input form-control" placeholder="" id="phone"
                                    name="phone" disabled value="{{ old('phone') }}" />
                                <input type="hidden" class="phone-input" name="phone" value="{{ old('phone') }}" />
                                <i class="fa-solid fa-phone-volume"></i>
                                <p class="country">
                                    +966
                                    <img src="{{ asset('front-end/images/flag.png') }}" />
                                </p>
                            </div>
                            <input type="hidden" name="type" value="customer" />
                            <div class="first">
                                <label for="email">البريد الإلكتروني</label>
                                <input type="email" value="{{ old('email') ?? '' }}"
                                    placeholder="اكتب البريد الإلكتروني هنا" id="email" name="email"
                                    class="form-control" />
                                <i class="fa-regular fa-envelope"></i>
                                <div class="invalid-feedback" id="email-error-message">
                                    @error('email')
                                        {{ $errors->first('email') }}
                                    @enderror
                                </div>
                            </div>
                            <input type="hidden" class="code" name="otp" value="{{ old('otp') }}" />
                            <div class="first">
                                <label for="inputpass">كلمة المرور</label>
                                <input type="password" placeholder="اكتب كلمة المرور هنا" id="inputpass1"
                                    name="password" class="form-control inputpass" />
                                <i class="fa-solid fa-lock"></i>
                                <div class="showEl" onclick="myFunction('inputpass1')">
                                    <i class="fa-regular fa-eye-slash"></i>
                                </div>
                                <div class="invalid-feedback" id="password-error-message">
                                    @error('password')
                                        {{ $errors->first('password') }}
                                    @enderror
                                </div>
                            </div>
                            <div class="first">
                                <label for="confirmpass">تأكيد كلمة المرور</label>
                                <input type="password" placeholder="اعد كتابة كلمة المرور هنا" id="confirmpass1"
                                    name="password_confirmation" class="form-control confirmpass" />
                                <i class="fa-solid fa-lock"></i>

                                <div class="showEl" onclick="myFunction2('confirmpass1')">
                                    <i class="fa-regular fa-eye-slash"></i>
                                </div>
                                <div class="invalid-feedback" id="password-confirmation-error-message">
                                    @error('password_confirmation')
                                        {{ $errors->first('password_confirmation') }}
                                    @enderror
                                </div>
                            </div>
                            <div class="first">
                                <input class="form-check-input " type="checkbox" value="" id="flexCheckDefault" />
                                <label class="form-check-label" for="flexCheckDefault">
                                    بتسجل العضوية أنت توافق علي
                                    <a href="{{ route('front.policy', ['page' => 'terms-conditions']) }}">الشروط
                                        والأحكام</a>
                                    و
                                    <a href="{{ route('front.policy', ['page' => 'privacy-policy']) }}">سياسة
                                        الخصوصيه</a>
                                </label>
                                <div class="invalid-feedback" id="check-error-message">

                                </div>
                            </div>
                            <div class="first">
                                <input type="submit" value="انشاء الحساب" class="form-control" />
                            </div>
                        </form>
                    </div>
                    <div id="option2-fields"
                        style="{{ $errors->count() && request('type') == 'owner' ? '' : 'display: none' }}">
                        <form method="post" action="#" onsubmit="event.preventDefault();submitForm();"
                            id="owner-form" enctype="multipart/form-data">
                            @csrf
                            <!-- Option 1 fields -->
                            <div class="first">
                                <label class="parent d-flex">
                                    <input type="file" name="profile" style="display: none;"
                                        onchange="previewImage(event,'owner')" accept="image/*">
                                    <div class="photo">
                                        <img id="owner-preview" src="{{ asset('front-end/images/icons/person.png') }}">
                                    </div>
                                    <div class="info">
                                        <h2>قم بإضافة صورة لك</h2>
                                        <p>الصورة أقل من 2 ميجا بايت</p>
                                    </div>
                                </label>
                            </div>
                            <div class="first">
                                <label for="fullname">الإسم بالكامل</label>
                                <input type="text" value="{{ old('name') ?? '' }}"
                                    placeholder="اكتب الإسم بالكامل هنا" id="fullname" name="name"
                                    class="form-control" />
                                <i class="fa-regular fa-user"></i>
                                <div class="invalid-feedback" id="name-error-message">
                                    @error('name')
                                        {{ $errors->first('name') }}
                                    @enderror
                                </div>
                            </div>
                            <div class="first">
                                <label for="phone">رقم الجوال</label>
                                <input type="text" class="phone-input form-control" placeholder="" id="phone"
                                    name="phone" disabled value="{{ old('phone') }}" />
                                <input type="hidden" class="phone-input" name="phone" value="{{ old('phone') }}" />
                                <i class="fa-solid fa-phone-volume"></i>
                                <p class="country">
                                    +966
                                    <img src="{{ asset('front-end/images/flag.png') }}" />
                                </p>
                            </div>
                            <input type="hidden" name="type" value="owner" />
                            <div class="first">
                                <label for="email">البريد الإلكتروني</label>
                                <input type="email" value="{{ old('email') ?? '' }}"
                                    placeholder="اكتب البريد الإلكتروني هنا" id="email" name="email"
                                    class="form-control" />
                                <i class="fa-regular fa-envelope"></i>
                                <div class="invalid-feedback" id="email-error-message">
                                    @error('email')
                                        {{ $errors->first('email') }}
                                    @enderror
                                </div>
                            </div>
                            <input type="hidden" class="code" name="otp" value="{{ old('otp') }}" />
                            <div class="first">
                                <label for="inputpass">كلمة المرور</label>
                                <input type="password" placeholder="اكتب كلمة المرور هنا" id="inputpass1"
                                    name="password" class="form-control inputpass" />
                                <i class="fa-solid fa-lock"></i>
                                <div class="showEl" onclick="myFunction('inputpass1')">
                                    <i class="fa-regular fa-eye-slash"></i>
                                </div>
                                <div class="invalid-feedback" id="password-error-message">
                                    @error('password')
                                        {{ $errors->first('password') }}
                                    @enderror
                                </div>
                            </div>
                            <div class="first">
                                <label for="confirmpass">تأكيد كلمة المرور</label>
                                <input type="password" placeholder="اعد كتابة كلمة المرور هنا" id="confirmpass1"
                                    name="password_confirmation" class="form-control confirmpass" />
                                <i class="fa-solid fa-lock"></i>

                                <div class="showEl" onclick="myFunction2('confirmpass1')">
                                    <i class="fa-regular fa-eye-slash"></i>
                                </div>
                                <div class="invalid-feedback" id="password-confirmation-error-message">
                                    @error('password_confirmation')
                                        {{ $errors->first('password_confirmation') }}
                                    @enderror
                                </div>
                            </div>
                            <div class="first">
                                <input class="form-check-input " type="checkbox" value="" id="flexCheckDefault" />
                                <label class="form-check-label" for="flexCheckDefault">
                                    بتسجل العضوية أنت توافق علي
                                    <a href="{{ route('front.policy', ['page' => 'terms-conditions']) }}">الشروط
                                        والأحكام</a>
                                    و
                                    <a href="{{ route('front.policy', ['page' => 'privacy-policy']) }}">سياسة
                                        الخصوصيه</a>
                                </label>
                                <div class="invalid-feedback" id="check-error-message">

                                </div>
                            </div>
                            <div class="first">
                                <input type="submit" value="انشاء الحساب" class="form-control" />
                            </div>
                        </form>
                    </div>
                    <div id="option3-fields"
                        style="{{ $errors->count() && request('type') == 'marketer' ? '' : 'display: none' }}">
                        <form method="post" action="#" onsubmit="event.preventDefault();submitForm();"
                            id="marketer-form" enctype="multipart/form-data">
                            @csrf
                            <!-- Option 3 fields -->
                            <div class="first">
                                <label class="parent d-flex">
                                    <input type="file" name="profile" style="display: none;"
                                        onchange="previewImage(event,'marketer')" accept="image/*">
                                    <div class="photo">
                                        <img id="marketer-preview"
                                            src="{{ asset('front-end/images/icons/person.png') }}">
                                    </div>
                                    <div class="info">
                                        <h2>قم بإضافة صورة لك</h2>
                                        <p>الصورة أقل من 2 ميجا بايت</p>
                                    </div>
                                </label>
                            </div>
                            <div class="first">
                                <label for="fullname">الاسم بالكامل</label>
                                <input type="text" value="{{ old('name') ?? '' }}" placeholder="محمد أحمد"
                                    id="fullname" name="name" class="form-control" />
                                <i class="fa-regular fa-user"></i>
                                <div class="invalid-feedback" id="name-error-message">
                                    @error('name')
                                        {{ $errors->first('name') }}
                                    @enderror
                                </div>
                            </div>
                            <div class="first">
                                <label for="phone">رقم الجوال</label>
                                <input type="text" class="phone-input form-control" placeholder="" id="phone"
                                    name="phone" disabled value="{{ old('phone') }}" />
                                <input type="hidden" class="phone-input" name="phone" value="{{ old('phone') }}" />
                                <i class="fa-solid fa-phone-volume"></i>
                                <p class="country">
                                    +966
                                    <img src="{{ asset('front-end/images/flag.png') }}" />
                                </p>
                            </div>
                            <div class="first">
                                <label for="email">البريد الإلكتروني</label>
                                <input type="email" placeholder="اكتب البريد الإلكتروني هنا" id="email"
                                    name="email" value="{{ old('email') ?? '' }}" class="form-control" />
                                <i class="fa-regular fa-envelope"></i>
                                <div class="invalid-feedback" id="email-error-message">
                                    @error('email')
                                        {{ $errors->first('email') }}
                                    @enderror
                                </div>
                            </div>
                            <div class="first">
                                <label for="advertisement_number">رقم رخصة فال</label>
                                <input type="number" placeholder="72001255877" id="advertisement_number"
                                    value="{{ old('advertisement_number') ?? '' }}" name="advertisement_number"
                                    class="form-control" />
                                <i class="fa-regular fa-envelope"></i>
                                <div class="invalid-feedback" id="advertisement-number-error-message">
                                    @error('advertisement_number')
                                        {{ $errors->first('advertisement_number') }}
                                    @enderror
                                </div>
                            </div>
                            <div class="first">
                                <label for="inputpass">كلمة المرور</label>
                                <input type="password" placeholder="اكتب كلمة المرور هنا" id="inputpass2"
                                    name="password" class="form-control inputpass" />
                                <i class="fa-solid fa-lock"></i>
                                <div class="showEl" onclick="myFunction('inputpass2')">
                                    <i class="fa-regular fa-eye-slash"></i>
                                </div>
                                <div class="invalid-feedback" id="password-error-message">
                                    @error('password')
                                        {{ $errors->first('password') }}
                                    @enderror
                                </div>
                            </div>
                            <div class="first">
                                <label for="confirmpass">تأكيد كلمة المرور</label>
                                <input type="password" placeholder="اعد كتابة كلمة المرور هنا" id="confirmpass2"
                                    name="password_confirmation" class="form-control confirmpass" />
                                <i class="fa-solid fa-lock"></i>
                                <div class="showEl" onclick="myFunction2('confirmpass2')">
                                    <i class="fa-regular fa-eye-slash"></i>
                                </div>
                                <div class="invalid-feedback" id="password-confirmation-error-message">
                                    @error('password_confirmation')
                                        {{ $errors->first('password_confirmation') }}
                                    @enderror
                                </div>
                            </div>
                            <input type="hidden" name="type" value="marketer" />
                            <input type="hidden" class="code" name="otp" value="{{ old('otp') }}" />
                            <div class="first">
                                <input class="form-check-input " type="checkbox" value="" id="flexCheckDefault" />
                                <label class="form-check-label" for="flexCheckDefault">
                                    بتسجل العضوية أنت توافق علي
                                    <a href="{{ route('front.policy', ['page' => 'terms-conditions']) }}">الشروط
                                        والأحكام</a>
                                    و
                                    <a href="{{ route('front.policy', ['page' => 'privacy-policy']) }}">سياسة
                                        الخصوصيه</a>
                                </label>
                                <div class="invalid-feedback" id="check-error-message">

                                </div>
                            </div>
                            <div class="first">
                                <input type="submit" value="انشاء الحساب" class="form-control" />
                            </div>
                    </div>
                    <div id="option5-fields"
                        style="{{ $errors->count() && request('type') == 'company' ? '' : 'display: none' }}">
                        <div id="company-form">
                            @csrf
                            <!-- Option 4 fields -->
                            <div class="first">
                                <label class="parent d-flex">
                                    <input type="file" name="profile" style="display: none;" class="company-input"
                                        onchange="previewImage(event,'company')" accept="image/*">
                                    <div class="photo">
                                        <img id="company-preview" src="{{ asset('front-end/images/icons/person.png') }}">
                                    </div>
                                    <div class="info">
                                        <h2>قم بإضافة صورة لك</h2>
                                        <p>الصورة أقل من 2 ميجا بايت</p>
                                    </div>
                                </label>
                            </div>
                            <div class="first">
                                <label for="fullname">اسم الشركة</label>
                                <input type="text" value="{{ old('name') ?? '' }}" placeholder="اكتب اسم الشركة هنا"
                                    id="fullname" name="name" class="form-control company-input" />
                                <i class="fa-regular fa-user"></i>
                                <div class="invalid-feedback" id="name-error-message">
                                    @error('name')
                                        {{ $errors->first('name') }}
                                    @enderror
                                </div>
                            </div>
                            <input type="hidden" name="type" class="company-input" value="company" />
                            <div class="first">
                                <label for="phone">رقم الجوال</label>
                                <input type="tel" placeholder="" class="phone-input " id="phone" name="phone"
                                    class="form-control" value="{{ old('phone') }}" disabled />
                                <i class="fa-solid fa-phone-volume"></i>
                                <p class="country">
                                    +966
                                    <img src="{{ asset('front-end/images/flag.png') }}" />
                                </p>
                                <input type="hidden" class="phone-input company-input" name="phone"
                                    value="{{ old('phone') }}" />
                            </div>
                            <input type="hidden" class="code company-input" name="otp"
                                value="{{ old('otp') }}" />
                            <div class="first">
                                <label for="email">البريد الإلكتروني</label>
                                <input type="email" value="{{ old('email') ?? '' }}"
                                    placeholder="اكتب البريد الإلكتروني هنا" id="email" name="email"
                                    class="form-control company-input" />
                                <i class="fa-regular fa-envelope"></i>
                                <div class="invalid-feedback" id="email-error-message">
                                    @error('email')
                                        {{ $errors->first('email') }}
                                    @enderror
                                </div>
                            </div>
                            <div class="first">
                                <label for="email">رقم رخصة فال (الشركات العقارية)</label>
                                <input type="number" placeholder="رقم رخصة فال" class="form-control" id="advertise"
                                    name="advertisement_number" class="form-control company-input" pattern="[0-9]{6,16}"
                                    value="{{ old('advertisement_number') }}" />
                                <i class="fa-regular fa-envelope"></i>
                                <div class="invalid-feedback" id="advertisement-error-message">
                                    @error('advertisement_number')
                                        {{ $errors->first('advertisement_number') }}
                                    @enderror
                                </div>
                            </div>
                            <div class="first">
                                <label for="email">نبذه عن الشركة</label>
                                <textarea rows="4" name="description" class="form-control company-input"
                                    placeholder="اكتب هنا نبذه عن الشركة">
                                {{ old('description') }}
                                </textarea>
                                <div class="invalid-feedback" id="description-error-message">
                                    @error('description')
                                        {{ $errors->first('description') }}
                                    @enderror
                                </div>
                            </div>
                            <input type="hidden" id="lat" name="lat" class="company-input"
                                value="{{ old('lat', 24.774265) }}" />
                            <input type="hidden" id="long" name="long" class="company-input"
                                value="{{ old('long', 46.738586) }}" />

                            <div class="row" style="height:400px;margin-top:5%;">
                                <input id="pac-input" class="controls" style="width:50%" type="text"
                                    placeholder="Search Box" />
                                <div id="map" style="height:100%"></div>
                            </div>
                            <div class="first">
                                <label for="logo">شعار الشركة</label>
                                <input type="file" accept="image/jpg,image/png,image/jpeg" id="logo"
                                    name="logo" onchange="uploadLogo(event)"
                                    class="form-control  @error('email') is-invalid @enderror company-input" />
                                <div class="invalid-feedback" id="logo-error-message">
                                    @error('logo')
                                        {{ $errors->first('logo') }}
                                    @enderror
                                </div>
                            </div>
                            <div class="first">
                                <label for="inputpass">كلمة المرور</label>
                                <input type="password" placeholder="اكتب كلمة المرور هنا" id="inputpass3"
                                    name="password" class="form-control inputpass company-input" />
                                <i class="fa-solid fa-lock"></i>
                                <div class="showEl" onclick="myFunction('inputpass3')">
                                    <i class="fa-regular fa-eye-slash"></i>
                                    <div class="invalid-feedback" id="password-error-message">
                                        @error('password')
                                            {{ $errors->first('password') }}
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="first">
                                <label for="confirmpass">تأكيد كلمة المرور</label>
                                <input type="password" placeholder="اعد كتابة كلمة المرور هنا" id="confirmpass3"
                                    name="password_confirmation" class="form-control confirmpass company-input" />
                                <i class="fa-solid fa-lock"></i>
                                <div class="showEl" onclick="myFunction2('confirmpass3')">
                                    <i class="fa-regular fa-eye-slash"></i>
                                </div>
                                <div class="invalid-feedback" id="password-confirmation-error-message">
                                    @error('password_confirmation')
                                        {{ $errors->first('password_confirmation') }}
                                    @enderror
                                </div>
                            </div>
                            <div class="first">
                                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" />
                                <label class="form-check-label" for="flexCheckDefault">
                                    بتسجل العضوية أنت توافق علي
                                    <a href="{{ route('front.policy', ['page' => 'terms-conditions']) }}">الشروط
                                        والأحكام</a>
                                    و
                                    <a href="{{ route('front.policy', ['page' => 'privacy-policy']) }}">سياسة
                                        الخصوصيه</a>
                                </label>
                                <div class="invalid-feedback" id="check-error-message">

                                </div>
                            </div>
                            <div class="first">
                                <button type="button" onclick="submitForm('company')" class="form-control" />انشاء
                                الحساب</button>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
            <div class="image">
                <img src="{{ asset('front-end/images/people.png') }}" />
                <div class="overlay"></div>
            </div>
        </div>
    </section>
@endsection

@push('custom-script')
    <script src="{{ asset('front-end/js/validations.js') }}"></script>
    <script src="{{ asset('front-end/js/verify.js') }}"></script>
    @include('partials.map-scripts')
    <script>
        const timerText = document.querySelector('#timer-code');
        const sendCodeBtn = document.querySelector('#sendBtn');
        const phoneInput = document.querySelector('#phone');
        const codeInputs = document.querySelectorAll('.code');
        let retrievedCode = '';
        let errorStatus = false;
        let formData = new FormData();
        const changeTimer = () => {
            let time = 60;
            sendCodeBtn.disabled = true;
            const timer = setInterval(() => {
                time--;
                timerText.innerHTML = `يرجي انتظار ${time} ثواني لاستلام رمز التحقق`;
                if (time === 0) {
                    clearInterval(timer);
                    timerText.innerHTML = `لم تصلك رسالة؟`;
                    sendCodeBtn.disabled = false;
                }
            }, 1000)
        }
        const sendCode = () => {
            if (!isValidPhone(phoneInput.value)) {
                phoneInput.classList.add('is-invalid');
                document.querySelector('#phone ~ .invalid-feedback').innerHTML = 'رقم الجوال غير صحيح';
                return;
            }

            axios.post('/api/v1/auth/generate-otp', {
                phone: `+966${phoneInput.value}`
            }).then(res => {
                retrievedCode = res.data.code;
                showOtpForm();
                changeTimer();
            }).catch(err => {
                if (!err)
                    return;
                phoneInput.classList.add('is-invalid');
                document.querySelector('#phone ~ .invalid-feedback').innerHTML = err.response.data.message;

            })
        }
        const showForm = () => {
            currentCode = getCode();

            codeInputs.forEach(element => {
                element.value = currentCode;
            });
            if (currentCode != retrievedCode) {
                let codeErrorMessage = document.querySelector('#code-error-message');
                codeErrorMessage.innerHTML = 'رمز التحقق غير صحيح';
                codeErrorMessage.classList.add('d-block');
                submitButton.disabled = true;
                return;
            }

            document.querySelector('#accountType').classList.remove('d-none');
            document.querySelector('#otpForm').classList.add('d-none');
        }

        const showOtpForm = () => {
            document.querySelector('#phone-form').classList.add('d-none');
            document.querySelector('#otpForm').classList.remove('d-none');
            document.querySelectorAll('.phone-input').forEach(element => {
                element.value = phoneInput.value
            });
        }
        const chooseAccountType = () => {
            showOptionFields();
        }
        @if ($errors->count())

            let currentTab = "customer";
        @else
            let currentTab = "{{ old('type') }}";
        @endif
        function showOptionFields() {
            document.querySelector('#accountType').classList.add('d-none');
            document.querySelector('#account').classList.remove('d-none');
            const choice = document.querySelector('input[name="account_type"]:checked').value;
            const option1Fields = document.getElementById('option1-fields');
            const option2Fields = document.getElementById('option2-fields');
            const option3Fields = document.getElementById('option3-fields');
            const option4Fields = document.getElementById('option5-fields');
            option1Fields.style.display = 'none';
            option2Fields.style.display = 'none';
            option3Fields.style.display = 'none';
            option4Fields.style.display = 'none';

            if (choice === 'customer') {
                currentTab = "customer";
                option1Fields.style.display = 'block';
            } else if (choice === 'owner') {
                currentTab = "owner";
                option2Fields.style.display = 'block';
            } else if (choice === 'marketer') {
                currentTab = "marketer";
                option3Fields.style.display = 'block';
            } else if (choice === 'company') {
                currentTab = "company";
                option4Fields.style.display = 'block';
            }

            const submitButton = document.getElementById('submitButton');
            submitButton.style.display = 'block';
        }



        const submitForm = () => {

            let currentForm = document.querySelector(`#${currentTab}-form`);
            let nameInput = currentForm.querySelector('#fullname');
            let descriptionInput = currentForm.querySelector('#description');
            let emailInput = currentForm.querySelector('#email');
            let passwordInput = currentForm.querySelector('.inputpass');
            let confirmPasswordInput = currentForm.querySelector('.confirmpass');
            let checkInput = currentForm.querySelector('#flexCheckDefault');
            let advertisementInput = currentForm.querySelector('#advertise');
            let advertisementMessage = currentForm.querySelector('#advertisement-error-message');

            let advertisementNumberInput = currentForm.querySelector('#advertisement_number');
            let advertisementNumberMessage = currentForm.querySelector('#advertisement_number-error-message');

            let logoInput = currentForm.querySelector('#logo');
            let logoMessage = currentForm.querySelector('#logo-error-message');
            let nameErrorMessage = currentForm.querySelector('#name-error-message');
            let descriptionErrorMessage = currentForm.querySelector('#description-error-message');
            let emailErrorMessage = currentForm.querySelector('#email-error-message');
            let passwordErrorMessage = currentForm.querySelector('#password-error-message');
            let confirmPasswordErrorMessage = currentForm.querySelector('#password-confirmation-error-message');
            let checkErrorMessage = currentForm.querySelector('#check-error-message');

            let errorStatuses = {
                name: false,
                email: false,
                password: false,
                confirmPassword: false,
                check: false,
                // advertisement: false
            }
            if (!isValidLength(nameInput.value, 3, 120)) {
                nameInput.classList.add('is-invalid');
                nameErrorMessage.innerHTML = "يجب ان يكون الاسم اكثر من 3 احرف واقل من ١٢٠ حرف";
                nameErrorMessage.classList.add('d-block');
                errorStatuses.name = true;
            } else {
                nameInput.classList.remove('is-invalid');
                nameErrorMessage.classList.remove('d-block');
                nameErrorMessage.innerHTML = "";
                errorStatuses.name = false;
            }
            if (!isValidEmail(emailInput.value)) {
                emailInput.classList.add('is-invalid');
                emailErrorMessage.innerHTML = 'البريد الالكتروني غير صحيح';
                emailErrorMessage.classList.add('d-block');
                errorStatuses.email = true;
            } else {
                emailInput.classList.remove('is-invalid');
                emailErrorMessage.classList.remove('d-block');
                emailErrorMessage.innerHTML = "";
                errorStatuses.email = false;
            }
            if (!isValidLength(passwordInput.value, 8, 120)) {
                passwordInput.classList.add('is-invalid');
                passwordErrorMessage.innerHTML = "يجب ان يكون كلمة المرور اكثر من 8 احرف واقل من ١٢٠ حرف";
                passwordErrorMessage.classList.add('d-block');
                errorStatuses.password = true;
            } else {
                passwordInput.classList.remove('is-invalid');
                passwordErrorMessage.classList.remove('d-block');
                passwordErrorMessage.innerHTML = "";
                errorStatuses.password = false;
            }
            if (!isValidLength(confirmPasswordInput.value, 8, 120)) {
                confirmPasswordInput.classList.add('is-invalid');
                confirmPasswordErrorMessage.innerHTML = "يجب ان يكون تاكيد كلمة المرور اكثر من 8 احرف واقل من ١٢٠ حرف";
                confirmPasswordErrorMessage.classList.add('d-block');
                errorStatuses.confirmPassword = true;
            } else {
                confirmPasswordInput.classList.remove('is-invalid');
                confirmPasswordErrorMessage.classList.remove('d-block');
                confirmPasswordErrorMessage.innerHTML = "";
                errorStatuses.confirmPassword = false;
            }
            if (passwordInput.value != confirmPasswordInput.value) {
                confirmPasswordInput.classList.add('is-invalid');
                confirmPasswordErrorMessage.innerHTML = "كلمة المرور غير متطابقة";
                confirmPasswordErrorMessage.classList.add('d-block');
                errorStatuses.confirmPassword = true;
            } else {
                confirmPasswordInput.classList.remove('is-invalid');
                confirmPasswordErrorMessage.classList.remove('d-block');
                confirmPasswordErrorMessage.innerHTML = "";
                errorStatuses.confirmPassword = false;
            }
            if (!checkInput.checked) {
                checkInput.classList.add('is-invalid');
                checkErrorMessage.innerHTML = "يجب الموافقة على الشروط والاحكام";
                checkErrorMessage.classList.add('d-block');
                errorStatuses.check = true;
            } else {
                checkInput.classList.remove('is-invalid');
                checkErrorMessage.innerHTML = "";
                checkErrorMessage.classList.remove('d-block');
                errorStatuses.check = false;
            }
            if (advertisementInput) {

                if (!/^(12)\d{8,20}$/.test(advertisementInput.value)) {
                    advertisementInput.classList.add('is-invalid');
                    advertisementMessage.innerHTML = "رخصة فال غير صحيح";
                    advertisementMessage.classList.add('d-block');
                    errorStatuses.advertisement = true;
                } else {
                    advertisementInput.classList.remove('is-invalid');
                    advertisementMessage.classList.remove('d-block');
                    advertisementMessage.innerHTML = "";
                    errorStatuses.advertisement = false;
                }
            }
            if (descriptionInput) {
                if (!isValidLength(descriptionInput.value, 3, 200)) {
                    descriptionInput.classList.add('is-invalid');
                    descriptionErrorMessage.innerHTML = "يجب ان يكون الاسم اكثر من 3 احرف واقل من 200 حرف";
                    descriptionErrorMessage.classList.add('d-block');
                    errorStatuses.description = true;
                } else {
                    descriptionInput.classList.remove('is-invalid');
                    descriptionErrorMessage.classList.remove('d-block');
                    descriptionErrorMessage.innerHTML = "";
                    errorStatuses.description = false;
                }
            }
            if (advertisementNumberInput) {

                if (!/^(11)\d{8,20}$/.test(advertisementNumberInput.value)) {
                    advertisementNumberInput.classList.add('is-invalid');
                    advertisementNumberMessage.innerHTML = "رخصة فال غير صحيح";
                    advertisementNumberMessage.classList.add('d-block');
                    errorStatuses.advertisement = true;
                } else {
                    advertisementNumberInput.classList.remove('is-invalid');
                    advertisementNumberMessage.classList.remove('d-block');
                    advertisementNumberMessage.innerHTML = "";
                    errorStatuses.advertisement = false;
                }
            }
            if (logoInput) {
                if (logoInput.value == "") {
                    logoInput.classList.add('is-invalid');
                    logoMessage.innerHTML = "الشعار مطلوب"
                    logoMessage.classList.add('d-block');
                    errorStatuses.logo = true;
                } else {
                    logoInput.classList.remove('is-invalid');
                    logoMessage.classList.remove('d-block');
                    logoMessage.innerHTML = "";
                    errorStatuses.logo = false;
                }
            }

            let errorStatus = false;
            for (const key in errorStatuses) {
                errorStatus |= errorStatuses[key];
            }
            if (errorStatus) {
                currentForm.action = "#"
                return;
            }
            if (currentTab != 'company') {
                currentForm.action = "{{ route('front.register') }}";
                currentForm.submit();
            }
            if (currentTab == 'company') {

                let comanyForm = document.createElement('form');
                comanyForm.method = 'post';
                comanyForm.action = "{{ route('front.register') }}";
                comanyForm.enctype = 'multipart/form-data';
                comanyForm.id = 'company-form';

                document.querySelectorAll('.company-input').forEach(element => {
                    let newElement = element.cloneNode(true);
                    newElement.name = element.name;
                    comanyForm.appendChild(newElement);

                    // formData.append(element.name, element.value);
                });
                let csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                comanyForm.appendChild(csrf);
                document.body.appendChild(comanyForm);
                comanyForm.submit();
                // formData.append('type', currentTab);
                // formData.append('_token', '{{ csrf_token() }}');
                // fetch('/register', {
                //     method: 'POST',
                //     body: formData
                // }).then(res => {
                //     console.log(res);
                //     return;
                //     if (res.status == 200) {
                //         window.location.href = "{{ route('front.index') }}";
                //     }
                // }).catch(err => {
                //     if (err) {
                //         let error = err.json();
                //         if (error.message) {
                //             alert(error.message);
                //         }
                //     }
                // })
            }
        }

        function uploadLogo(event) {
            const input = event.target;
            if (input.files && input.files[0]) {
                formData.append('logo', input.files[0]);

            }
        }

        function previewImage(event, type) {
            const input = event.target;
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById(type + '-preview').src = e.target.result;
                };
                if (currentTab == 'company')
                    formData.append('profile', input.files[0]);
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endpush
