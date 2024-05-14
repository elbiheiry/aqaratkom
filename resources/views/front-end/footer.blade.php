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
                            <a
                                href="https://eservicesredp.rega.gov.sa/public/OfficesBroker/LicenseDetails/Bmlp/08dc0147-d5ec-453d-8b9c-22dd84e023e9"><img
                                    src="{{ asset('front-end/images/authority-logo.svg') }}"></a>
                            <p>مرخصة من الهيئة العامة للعقار</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="links">
                        <h2>روابط سريعة</h2>
                        <ul>
                            <li><a href="{{ route('front.aqar.index') }}?type=sell">عقارات للبيع</a></li>
                            <li><a href="{{ route('front.aqar.index') }}?type=rent">عقارات للإيجار</a></li>
                            <li>
                                @if (auth()->guest() || auth()->user()->type != 'company' || auth()->user()->type != 'marketer')
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#marketRequest">الشركات
                                        العقارية</a>
                                @else
                                    <a href="{{ route('front.companies') }}">الشركات العقارية</a>
                                @endif
                            </li>
                            <li>
                                @if (auth()->guest() || auth()->user()->type != 'company' || auth()->user()->type != 'marketer')
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#marketRequest">المسوقين
                                        العقارين</a>
                                @else
                                    <a href="{{ route('front.companies') }}">المسوقين العقارين</a>
                                @endif
                            </li>
                            @auth

                                @if (auth()->user()->type != 'customer')
                                    <li><a href="{{ route('front.profile.packages') }}">الباقات والإشتراكات</a></li>
                                @endif
                            @endauth

                        </ul>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="links">
                        <h2>روابط مهمة</h2>
                        <ul>
                            <li><a href="{{ url('/page/about') }}">من نحن</a></li>
                            <li><a href="{{ route('suggestions.show') }}">الشكاوي والمقترحات</a></li>
                            <li><a href="{{ url('/page/privacy-policy') }}">سياسة الخصوصية</a></li>
                            <li><a href="{{ url('/page/property-rights-policy') }}">حقوق الملكية</a></li>
                            <li><a href="{{ url('/page/terms-conditions') }}">الشروط والأحكام</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="social">
                        <h2>تابعنا علي</h2>
                        <ul class="d-flex">
                            <li><a href="{{ $settings['contact-us']['twitter']['value'] }}"><i
                                        class="fa-brands fa-twitter"></i></a></li>
                            <li><a href="{{ $settings['contact-us']['facebook']['value'] }}"><i
                                        class="fa-brands fa-facebook-f"></i></a></li>
                            <li><a href="{{ $settings['contact-us']['instagram']['value'] }}"><i
                                        class="fa-brands fa-instagram"></i></a></li>
                            <li><a href="{{ $settings['contact-us']['linkedin']['value'] }}"><i
                                        class="fa-brands fa-linkedin-in"></i></a></li>
                        </ul>
                        <div class="number">
                            <h3>الرقم الموحد</h3>
                            <p>
                                <a href="tel:{{ $settings['contact-us']['phone']['value'] }}">
                                    <i class="fa-solid fa-phone-volume"></i>
                                    <span>{{ $settings['contact-us']['phone']['value'] }}</span>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if (!request()->routeIs('front.index'))
        <div class="modal fade" id="marketRequest" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header modal-header-marketing">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="modal-body modal-marcketing text-center">
                        <img src="{{ asset('front-end/images/Layer_x0020_1.svg') }}">
                        <h2>عذرا</h2>
                        <p>هذه الخدمة متاحة للمسوقين العقارين والشركات العقارية</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <!-- end of top-footer -->
    <!--start of bottom-footer -->
    <div class="bottom-footer">
        <h2>جميع الحقوق محفوظة لعقارتكم @ {{ now()->format('Y') }}</h2>
    </div>
</footer>
<script>
    function iOS() {
        return [
                'iPad Simulator',
                'iPhone Simulator',
                'iPod Simulator',
                'iPad',
                'iPhone',
                'iPod'
            ].includes(navigator.platform)
            // iPad on iOS 13 detection
            ||
            (navigator.userAgent.includes("Mac") && "ontouchend" in document)
    }

    function isAndroid() {
        var userAgent = navigator.userAgent.toLowerCase();
        return userAgent.indexOf("android") > -1;
    }
    // if (isAndroid() || iOS()) {
    //     let url = window.location.href;
    //     if (url.includes("/aqar/"))
    //         window.location.href = "https://m.aqaratikom.com/#/adDetails_page/" + url.replace(
    //             "https://aqaratikom.com/aqar/", "");
    //     window.location.href = "https://m.aqaratikom.com/";
    // }
    @if (!request()->routeIs('payment'))
        var botPattern =
            "(googlebot\/|bot|Googlebot-Mobile|Googlebot-Image|Google favicon|Mediapartners-Google|bingbot|slurp|java|wget|curl|Commons-HttpClient|Python-urllib|libwww|httpunit|nutch|phpcrawl|msnbot|jyxobot|FAST-WebCrawler|FAST Enterprise Crawler|biglotron|teoma|convera|seekbot|gigablast|exabot|ngbot|ia_archiver|GingerCrawler|webmon |httrack|webcrawler|grub.org|UsineNouvelleCrawler|antibot|netresearchserver|speedy|fluffy|bibnum.bnf|findlink|msrbot|panscient|yacybot|AISearchBot|IOI|ips-agent|tagoobot|MJ12bot|dotbot|woriobot|yanga|buzzbot|mlbot|yandexbot|purebot|Linguee Bot|Voyager|CyberPatrol|voilabot|baiduspider|citeseerxbot|spbot|twengabot|postrank|turnitinbot|scribdbot|page2rss|sitebot|linkdex|Adidxbot|blekkobot|ezooms|dotbot|Mail.RU_Bot|discobot|heritrix|findthatfile|europarchive.org|NerdByNature.Bot|sistrix crawler|ahrefsbot|Aboundex|domaincrawler|wbsearchbot|summify|ccbot|edisterbot|seznambot|ec2linkfinder|gslfbot|aihitbot|intelium_bot|facebookexternalhit|yeti|RetrevoPageAnalyzer|lb-spider|sogou|lssbot|careerbot|wotbox|wocbot|ichiro|DuckDuckBot|lssrocketcrawler|drupact|webcompanycrawler|acoonbot|openindexspider|gnam gnam spider|web-archive-net.com.bot|backlinkcrawler|coccoc|integromedb|content crawler spider|toplistbot|seokicks-robot|it2media-domain-crawler|ip-web-crawler.com|siteexplorer.info|elisabot|proximic|changedetection|blexbot|arabot|WeSEE:Search|niki-bot|CrystalSemanticsBot|rogerbot|360Spider|psbot|InterfaxScanBot|Lipperhey SEO Service|CC Metadata Scaper|g00g1e.net|GrapeshotCrawler|urlappendbot|brainobot|fr-crawler|binlar|SimpleCrawler|Livelapbot|Twitterbot|cXensebot|smtbot|bnf.fr_bot|A6-Indexer|ADmantX|Facebot|Twitterbot|OrangeBot|memorybot|AdvBot|MegaIndex|SemanticScholarBot|ltx71|nerdybot|xovibot|BUbiNG|Qwantify|archive.org_bot|Applebot|TweetmemeBot|crawler4j|findxbot|SemrushBot|yoozBot|lipperhey|y!j-asr|Domain Re-Animator Bot|AddThis)";
        var re = new RegExp(botPattern, 'i');
        var userAgent = navigator.userAgent;
        const isCrawler = () => {
            return re.test(userAgent) || /bot|googlebot|crawler|spider|robot|crawling/i.test(userAgent)
        }
        if (isAndroid() && !isCrawler()) {
            window.location.href = "{{ $settings['app']['google_play']['value'] }}";
        }
        if (iOS() && !isCrawler()) {
            window.location.href = "{{ $settings['app']['app_store']['value'] }}";
        }
    @endif
</script>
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
