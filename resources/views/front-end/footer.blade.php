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
                <div class="parent d-flex">
                    <div class="social">
                        <ul class="d-flex">
                            <li>
                                <a href="{{ $settings['contact-us']['twitter']['value'] }}">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                            </li>
                            <li>
                                <a href="{{ $settings['contact-us']['facebook']['value'] }}">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>
                            </li>
                            <li>
                                <a href="{{ $settings['contact-us']['instagram']['value'] }}">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                            </li>
                            <li>
                                <a href="{{ $settings['contact-us']['linkedin']['value'] }}">
                                    <i class="fa-brands fa-linkedin-in"></i>
                                </a>
                            </li>
                            <li class="marouf">
                                <a href="https://maroof.sa/231111" target="_blank">
                                    <img src="{{ asset('front-end/images/gold-logo.png') }}" />
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="pages">
                        <ul class="d-flex">
                            <li>
                                <a href="{{ route('front.policy', ['page' => 'terms-conditions']) }}">شروط الإعلان علي
                                    الموقع</a>
                            </li>
                            <li>
                                <a href="{{ route('front.policy', ['page' => 'privacy-policy']) }}">سياسية الخصوصية</a>
                            </li>
                            <li>
                                <a href="{{ route('front.policy', ['page' => 'property-rights-policy']) }}"> حقوق
                                    الملكيه </a>
                            </li>
                            <li>
                                <a href="{{ route('suggestions.show') }}"> الشكاوي والمقترحات</a>
                            </li>
                        </ul>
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
