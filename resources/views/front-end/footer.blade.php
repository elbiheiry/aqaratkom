<section class="add-aqar downloadNow" style="margin-top:4rem">
    <div class="container">
        <div class="the-title">
            <div class="first">
                <h2>
                    حمل التطبيق الآن
                </h2>
                <p>
                    اضغط على الرابط لتحميل تطبيق عقارتكم للهواتف الذكية وتصفح آلاف
                    العقارات المعتمدة من منصة عقارتكم
                </p>
                <ul class="d-flex">
                    <li>
                        <a href="{{ $settings['app']['google_play']['value'] }}"><img
                                src="{{ asset('front-end/images/app/PlayStore.png') }}" /></a>
                    </li>
                    <li>
                        <a href="{{ $settings['app']['app_store']['value'] }}" class="hvr-bounce-in"><img
                                src="{{ asset('front-end/images/app/AppStore.png') }}" /></a>
                    </li>
                </ul>
            </div>
            <div class="second">
                <img src="{{ asset('front-end/images/app/mobile.png') }}" />
            </div>
        </div>
    </div>
</section>
<footer>
    <!--start of top-footer -->
    <div class="top-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="log-footer">
                        <div class="logo">
                            <img src="{{ asset('front-end/images/logo-footer.svg') }}">
                        </div>
                        <div class="headquater">
                            <img src="{{ asset('front-end/images/rega-optimized.png') }}">
                            <p>مرخصة من الهيئة العامة للعقار</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="links">
                        <h2>روابط سريعة</h2>
                        <ul>
                            <li><a href="#">عقارات للبيع</a></li>
                            <li><a href="#">عقارات للإيجار</a></li>
                            <li><a href="#">الشركات العقارية</a></li>
                            <li><a href="#">المسوقين العقارين</a></li>
                            <li><a href="#">الباقات والإشتراكات</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="links">
                        <h2>روابط مهمة</h2>
                        <ul>
                            <li><a href="#">من نحن</a></li>
                            <li><a href="{{ route('suggestions.show') }}">الشكاوي والمقترحات</a></li>
                            <li><a href="#">سياسة الخصوصية</a></li>
                            <li><a href="#">حقوق الملكية</a></li>
                            <li><a href="#">الشروط والأحكام</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="social">
                        <h2>تابعنا علي</h2>
                        <ul class="d-flex">
                            <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                        </ul>
                        <div class="number">
                            <h3>الرقم الموحد</h3>
                            <p>
                                <a href="tel:9200412547">
                                    <i class="fa-solid fa-phone-volume"></i>
                                    <span>9200412547</span>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end of top-footer -->
    <!--start of bottom-footer -->
    <div class="bottom-footer">
        <h2>جميع الحقوق محفوظة لعقارتكم @2022</h2>
    </div>
</footer>
<!-- end of bottom-footer -->
<!-- end of footer -->
<!--framework js -->
<script src="{{ asset('front-end/js/jquery.js ') }}"></script>
<script src="{{ asset('front-end/js/bootstrap.bundle.min.js ') }}"></script>
<script src="{{ asset('front-end/js/all.min.js ') }}"></script>
<script src="{{ asset('front-end/js/owl.carousel.min.js ') }}"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<!-- Select2 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.2.2/axios.min.js"
    integrity="sha512-QTnb9BQkG4fBYIt9JGvYmxPpd6TBeKp6lsUrtiVQsrJ9sb33Bn9s0wMQO9qVBFbPX3xHRAsBHvXlcsrnJjExjg=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="{{ asset('front-end/js/main.js ') }}"></script>
@stack('custom-script')
