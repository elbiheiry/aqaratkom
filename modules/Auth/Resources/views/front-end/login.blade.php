@extends('front-end.main')
@section('content')
    <section class="register">
        <div class="parent d-flex">
            <div class="fill-data">
                <div class="enroll">
                    <h2 class="title">تسجيل الدخول</h2>
                    <p class="sub-title">
                        لتسجيل حساب جديد يرجي تعبئة البيانات التالية
                    </p>
                    <form method="post" action="{{ route('front.login.store') }}">
                        @csrf
                        <div class="first">
                            <label for="phone">رقم الجوال</label>
                            <input type="tel" placeholder="521365478" value="{{ old('phone') }}" id="phone"
                                name="phone" class="form-control @error('phone') is-invalid @enderror" />
                            <i class="fa-solid fa-phone-volume"></i>
                            <p class="country">
                                +966
                                <img src="{{ asset('front-end/images/flag.png') }}" />
                            </p>
                            @error('phone')
                                <div class="invalid-feedback">
                                    {{ $errors->first('phone') }}
                                </div>
                            @enderror


                        </div>
                        <div class="first">
                            <label for="inputpass">كلمة المرور</label>
                            <input type="password" placeholder="***********" id="inputpass" name="password"
                                class="form-control @error('password') is-invalid @enderror" />
                            <i class="fa-solid fa-lock"></i>
                            <div class="showEl" onclick="myFunction()">
                                <i class="fa-regular fa-eye-slash"></i>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $errors->first('password') }}
                                </div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-between">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" />
                                <label class="form-check-label" for="flexCheckDefault">
                                    تذكر كلمة المرور
                                </label>
                            </div>
                            <div class="forget">
                                <a href="{{ route('front.forget-password') }}">نسيت كلمة المرور؟</a>
                            </div>
                        </div>
                        <div class="first">
                            <input type="submit" value="تسجيل الدخول" class="form-control" />
                        </div>
                    </form>
                    <p class="haveAccount">
                        ليس لديك حساب ؟
                        <a href="{{ route('front.register') }}">انشاء حساب جديد</a>
                    </p>
                </div>
            </div>
            <div class="image">
                <img src="{{ asset('front-end/images/people.png') }}" />
                <div class="overlay"></div>
            </div>
        </div>
    </section>
@endsection
