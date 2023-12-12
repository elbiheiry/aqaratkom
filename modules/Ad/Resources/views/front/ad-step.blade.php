@extends('front-end.main')
@push('custom-style')
@endpush
@section('content')
    <section class="breadcramp">
        <div class="container">
            <ul class="d-flex">
                <li>
                    <a href="index.html">الرئسية</a>
                </li>
                <span>></span>
                &nbsp;
                <span>></span>
                &nbsp;
                <li>إضافة إعلان</li>
            </ul>
        </div>
    </section>

    <section class="addSteps">
        <div class="container">
            <div class="row">
                <div class="col-md-6 offset-md-3">

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1">
                        <label class="form-check-label" for="flexRadioDefault1">
                            <div class="parent d-flex">
                                <div class="photo">
                                    {{-- images/Group 44648.svg --}}
                                    <img src="{{ asset('front-end/images/Group 44648.svg') }}">
                                </div>
                                <div class="info">
                                    <h2>اضافة اعلان مرخص</h2>
                                    <p>لدي رقم ترخيص الاعلان</p>
                                </div>
                            </div>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2">
                        <label class="form-check-label" for="flexRadioDefault2">
                            <div class="parent d-flex">
                                <div class="photo">
                                    <img src="{{ asset('front-end/images/Group 44648.svg') }}">
                                </div>
                                <div class="info">
                                    <h2>اضافة اعلان (مع إصدار ترخيص)</h2>
                                    <p>إصدار الترخص سيكون من خلال منصة عقاراتكمـ</p>
                                </div>
                            </div>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2">
                        <label class="form-check-label" for="flexRadioDefault2">
                            <div class="parent d-flex">
                                <div class="photo">
                                    <img src="{{ asset('front-end/images/Group 44648.svg') }}">
                                </div>
                                <div class="info">
                                    <h2>اضافة طلب تسويق</h2>
                                    <p>بيانات الطلب تظهر للوساطاء المرخصين فقط</p>
                                </div>
                            </div>
                        </label>
                    </div>
                    <button type="submit">
                        استمرار
                    </button>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('custom-script')
@endpush
