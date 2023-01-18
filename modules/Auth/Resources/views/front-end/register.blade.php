@extends('front-end.main')

@section('content')
    <section class="register">
        <div class="parent d-flex">
            <div class="fill-data">
                <div class="enroll">
                    <ul class="nav nav-pills d-flex" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-person-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-person" type="button" role="tab" aria-controls="pills-person"
                                aria-selected="true">
                                فرد
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-marketer-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-marketer" type="button" role="tab"
                                aria-controls="pills-marketer" aria-selected="false">
                                مسوق عقاري
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-company-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-company" type="button" role="tab" aria-controls="pills-company"
                                aria-selected="false">
                                شركة
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-person" role="tabpanel"
                            aria-labelledby="pills-person-tab">
                            <form method="post" action="">
                                <div class="first">
                                    <label for="fullname">الاسم الكامل</label>
                                    <input type="text" placeholder="محمد أحمد" id="fullname" name="fullname"
                                        class="form-control" />
                                    <i class="fa-regular fa-user"></i>
                                </div>
                                <div class="first">
                                    <label for="phone">رقم الجوال</label>
                                    <input type="tel" placeholder="521365478" id="phone" name="phone"
                                        class="form-control" />
                                    <i class="fa-solid fa-phone-volume"></i>
                                    <p class="country">
                                        +966
                                        <img src="{{ asset('front-end/images/flag.png') }}" />
                                    </p>
                                </div>
                                <div class="first">
                                    <label for="email">البريد الإلكتروني</label>
                                    <input type="email" placeholder="mohamed@gmail.com" id="email" name="email"
                                        class="form-control" />
                                    <i class="fa-regular fa-envelope"></i>
                                </div>
                                <div class="first">
                                    <label for="inputpass">كلمة المرور</label>
                                    <input type="password" placeholder="***********" id="inputpass" name="pass"
                                        class="form-control" />
                                    <i class="fa-solid fa-lock"></i>
                                    <div class="showEl" onclick="myFunction()">
                                        <i class="fa-regular fa-eye-slash"></i>
                                    </div>
                                </div>
                                <div class="first">
                                    <label for="confirmpass">تأكيد كلمة المرور</label>
                                    <input type="password" placeholder="***********" id="confirmpass" name="confirm"
                                        class="form-control" />
                                    <i class="fa-solid fa-lock"></i>
                                    <div class="showEl" onclick="myFunction2()">
                                        <i class="fa-regular fa-eye-slash"></i>
                                    </div>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" />
                                    <label class="form-check-label" for="flexCheckDefault">
                                        بتسجل العضوية أنت توافق علي
                                        <a href="#">الشروط والأحكام</a>
                                        و
                                        <a href="#">سياسة الخصوصيه</a>
                                    </label>
                                </div>
                                <div class="first">
                                    <input type="submit" value="انشاء الحساب" class="form-control" />
                                </div>
                            </form>
                            <p class="haveAccount">
                                لديك حساب ؟
                                <a href="#">سجل دخول الان</a>
                            </p>
                        </div>

                        <div class="tab-pane fade" id="pills-marketer" role="tabpanel"
                            aria-labelledby="pills-marketer-tab">
                            <form method="post" action="">
                                <div class="first">
                                    <label for="fullname">الاسم الكامل</label>
                                    <input type="text" placeholder="محمد أحمد" id="fullname" name="fullname"
                                        class="form-control" />
                                    <i class="fa-regular fa-user"></i>
                                </div>
                                <div class="first">
                                    <label for="phone">رقم الجوال</label>
                                    <input type="tel" placeholder="521365478" id="phone" name="phone"
                                        class="form-control" />
                                    <i class="fa-solid fa-phone-volume"></i>
                                    <p class="country">
                                        +966
                                        <img src="images/flag.png" />
                                    </p>
                                </div>
                                <div class="first">
                                    <label for="advertise">رقم المعلن</label>
                                    <input type="tel" placeholder="25145879" id="advertise" name="advertise"
                                        class="form-control" />
                                    <img src="images/icons/megaphone.png" class="mice" />
                                </div>
                                <div class="first">
                                    <label for="email">البريد الإلكتروني</label>
                                    <input type="email" placeholder="mohamed@gmail.com" id="email" name="email"
                                        class="form-control" />
                                    <i class="fa-regular fa-envelope"></i>
                                </div>
                                <div class="first">
                                    <label for="inputpass">كلمة المرور</label>
                                    <input type="password" placeholder="***********" id="inputpass" name="pass"
                                        class="form-control" />
                                    <i class="fa-solid fa-lock"></i>
                                    <div class="showEl" onclick="myFunction()">
                                        <i class="fa-regular fa-eye-slash"></i>
                                    </div>
                                </div>
                                <div class="first">
                                    <label for="confirmpass">تأكيد كلمة المرور</label>
                                    <input type="password" placeholder="***********" id="confirmpass" name="confirm"
                                        class="form-control" />
                                    <i class="fa-solid fa-lock"></i>
                                    <div class="showEl" onclick="myFunction2()">
                                        <i class="fa-regular fa-eye-slash"></i>
                                    </div>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault" />
                                    <label class="form-check-label" for="flexCheckDefault">
                                        بتسجل العضوية أنت توافق علي
                                        <a href="#">الشروط والأحكام</a>
                                        و
                                        <a href="#">سياسة الخصوصيه</a>
                                    </label>
                                </div>
                                <div class="first">
                                    <input type="submit" value="انشاء الحساب" class="form-control" />
                                </div>
                            </form>
                            <p class="haveAccount">
                                لديك حساب ؟
                                <a href="#">سجل دخول الان</a>
                            </p>
                        </div>
                        <div class="tab-pane fade" id="pills-company" role="tabpanel"
                            aria-labelledby="pills-company-tab">
                            <form method="post" action="">
                                <div class="first">
                                    <label for="fullname">الاسم الكامل</label>
                                    <input type="text" placeholder="محمد أحمد" id="fullname" name="fullname"
                                        class="form-control" />
                                    <i class="fa-regular fa-user"></i>
                                </div>
                                <div class="first">
                                    <label for="phone">رقم الجوال</label>
                                    <input type="tel" placeholder="521365478" id="phone" name="phone"
                                        class="form-control" />
                                    <i class="fa-solid fa-phone-volume"></i>
                                    <p class="country">
                                        +966
                                        <img src="images/flag.png" />
                                    </p>
                                </div>
                                <div class="first">
                                    <label for="advertise">رقم السجل التجارى</label>
                                    <input type="tel" placeholder="25145879" id="advertise" name="advertise"
                                        class="form-control" />
                                    <i class="fa-regular fa-file"></i>
                                </div>
                                <div class="first">
                                    <label for="email">البريد الإلكتروني</label>
                                    <input type="email" placeholder="mohamed@gmail.com" id="email" name="email"
                                        class="form-control" />
                                    <i class="fa-regular fa-envelope"></i>
                                </div>
                                <div class="first">
                                    <label for="inputpass">كلمة المرور</label>
                                    <input type="password" placeholder="***********" id="inputpass" name="pass"
                                        class="form-control" />
                                    <i class="fa-solid fa-lock"></i>
                                    <div class="showEl" onclick="myFunction()">
                                        <i class="fa-regular fa-eye-slash"></i>
                                    </div>
                                </div>
                                <div class="first">
                                    <label for="confirmpass">تأكيد كلمة المرور</label>
                                    <input type="password" placeholder="***********" id="confirmpass" name="confirm"
                                        class="form-control" />
                                    <i class="fa-solid fa-lock"></i>
                                    <div class="showEl" onclick="myFunction2()">
                                        <i class="fa-regular fa-eye-slash"></i>
                                    </div>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault" />
                                    <label class="form-check-label" for="flexCheckDefault">
                                        بتسجل العضوية أنت توافق علي
                                        <a href="#">الشروط والأحكام</a>
                                        و
                                        <a href="#">سياسة الخصوصيه</a>
                                    </label>
                                </div>
                                <div class="first">
                                    <input type="submit" value="انشاء الحساب" class="form-control" />
                                </div>
                            </form>
                            <p class="haveAccount">
                                لديك حساب ؟
                                <a href="#">سجل دخول الان</a>
                            </p>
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
