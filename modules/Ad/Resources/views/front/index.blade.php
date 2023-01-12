@extends('front-end.main')
@section('content')
    <section class="topSelectSearch">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <select id="order" class="js-states form-control">
                        <option></option>
                        <option>السعر الأعلى إلي الأقل</option>
                        <option>السعر الأقل إلي الأعلي</option>
                        <option>الأحدث</option>
                        <option>المساحة - الأكبر إلي الأصغر</option>
                        <option>المساحة - الأصغر إلي الأكبر</option>
                        <option>البناء - الأقدم إلي الأحدث</option>
                    </select>
                </div>
                <div class="col-md-4 offset-md-1">
                    <div class="detectCountry d-flex">
                        <div class="search">
                            <button><i class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                        <div class="country">
                            <select id="country" class="js-states">
                                <option></option>
                                <option>الرياض</option>
                                <option>مكه</option>
                                <option>القصيم</option>
                                <option>أبها</option>
                                <option>جده</option>
                                <option>الدمام</option>
                            </select>
                        </div>
                        <div class="destination">
                            <select id="destination" class="js-states">
                                <option></option>
                                <option>الرياض</option>
                                <option>مكه</option>
                                <option>القصيم</option>
                                <option>أبها</option>
                                <option>جده</option>
                                <option>الدمام</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 offset-md-2">
                    <div class="showMap">
                        <a href="#">
                            <img src="{{ asset('front-end/images/icons/map.png') }}" />
                            عرض الخريطة
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="filteration">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="search-filter">
                        <div class="title">
                            <p>فلتر البحث</p>
                        </div>
                        <div class="choosing">
                            <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                                <input type="radio" onclick="changeType('sell')" class="btn-check" name="btnradio"
                                    id="sellBtn" autocomplete="off" />
                                <label class="btn" for="sellBtn">للبيع</label>

                                <input type="radio" onclick="changeType('rent')" class="btn-check" name="btnradio"
                                    id="rentBtn" autocomplete="off" />
                                <label class="btn" for="rentBtn">للإيجار</label>
                            </div>
                        </div>
                        <div class="budget">
                            <p>الميزانية ( ريال سعودي)</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="low">
                                        <label>أقل سعر</label>
                                        <select id="lowest" class="js-states">
                                            <option></option>
                                            <option>200000 ر.س</option>
                                            <option>300000 ر.س</option>
                                            <option>400000 ر.س</option>
                                            <option>500000 ر.س</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="high">
                                        <label>أعلى سعر</label>
                                        <select id="highest" class="js-states">
                                            <option></option>
                                            <option>200000 ر.س</option>
                                            <option>300000 ر.س</option>
                                            <option>400000 ر.س</option>
                                            <option>500000 ر.س</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-12">
                                    <div id="slider-range"></div>
                                </div>
                            </div>
                            <div class="slider-labels d-flex justify-content-around">
                                <div class="caption">
                                    <span id="slider-range-value2"></span>
                                </div>
                                <div class="caption text-right">
                                    <span id="slider-range-value1"></span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <form>
                                        <input type="hidden" name="min-value" value="" />
                                        <input type="hidden" name="max-value" value="" />
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="aqarType">
                            <p>نوع العقار</p>
                            <div class="btn-group d-flex justify-content-between" role="group"
                                aria-label="Basic radio toggle button group">
                                <div>
                                    @foreach ($categories as $category)
                                        <input type="hidden" value="{{ $category->is_building }}"
                                            id="category-{{ $category->id }}" />
                                        <input type="radio" class="btn-check categoryBtn" name="btnradio1"
                                            id="type{{ $loop->index }}" autocomplete="off"
                                            onclick="changeCategory({{ $category->id }})" value="{{ $category->id }}" />

                                        <label class="btn" for="type{{ $loop->index }}">
                                            <img src="{{ $category->formattedUrl }}" class="category-icon" />
                                            <span>{{ $category->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="aqarType bedrooms">
                            <p>غرف نوم</p>
                            <div class="btn-group d-flex justify-content-center" role="group"
                                aria-label="Basic checkbox toggle button group">
                                <div>
                                    <input type="checkbox" class="btn-check" id="btncheck1" autocomplete="off" />
                                    <label class="btn" for="btncheck1">1</label>

                                    <input type="checkbox" class="btn-check" id="btncheck2" autocomplete="off" />
                                    <label class="btn" for="btncheck2">2</label>

                                    <input type="checkbox" class="btn-check" id="btncheck3" autocomplete="off" />
                                    <label class="btn" for="btncheck3">3</label>
                                    <input type="checkbox" class="btn-check" id="btncheck4" autocomplete="off" />
                                    <label class="btn" for="btncheck4">4</label>
                                    <input type="checkbox" class="btn-check" id="btncheck5" autocomplete="off" />
                                    <label class="btn" for="btncheck5">5</label>
                                    <input type="checkbox" class="btn-check" id="btncheck6" autocomplete="off" />
                                    <label class="btn" for="btncheck6">6</label>
                                    <input type="checkbox" class="btn-check" id="btncheck7" autocomplete="off" />
                                    <label class="btn" for="btncheck7">7</label>
                                </div>
                            </div>
                        </div>
                        <div class="budget">
                            <p>مساحة العقار</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="low">
                                        <label>أقل سعر</label>
                                        <select id="lowestSize" class="js-states">
                                            <option></option>
                                            <option>200000 ر.س</option>
                                            <option>300000 ر.س</option>
                                            <option>400000 ر.س</option>
                                            <option>500000 ر.س</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="high">
                                        <label>أعلى سعر</label>
                                        <select id="highestSize" class="js-states">
                                            <option></option>
                                            <option>200000 ر.س</option>
                                            <option>300000 ر.س</option>
                                            <option>400000 ر.س</option>
                                            <option>500000 ر.س</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-12">
                                    <div id="slider-rangesize"></div>
                                </div>
                            </div>
                            <div class="slider-labels d-flex justify-content-around">
                                <div class="caption">
                                    <span id="slider-range-value2size"></span>
                                </div>
                                <div class="caption text-right">
                                    <span id="slider-range-value1size"></span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <form>
                                        <input type="hidden" name="min-valuesize" value="" />
                                        <input type="hidden" name="max-valuesize" value="" />
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="aqarType placeDirection">
                            <p>الواجهات في الرياض</p>
                            <div class="btn-group d-flex justify-content-between" role="group"
                                aria-label="Basic radio toggle button group">
                                <div>
                                    <input type="radio" class="btn-check" name="place" id="est"
                                        autocomplete="off" checked />
                                    <label class="btn" for="est">
                                        شرق الرياض
                                    </label>

                                    <input type="radio" class="btn-check" name="place" id="south"
                                        autocomplete="off" />
                                    <label class="btn" for="south">
                                        جنوب الرياض
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="aqarType placeDirection ageBuilding">
                            <p>عمر العقار</p>
                            <div class="btn-group d-flex justify-content-between" role="group"
                                aria-label="Basic radio toggle button group">
                                <div>
                                    <input type="radio" class="btn-check" name="age" id="age1"
                                        autocomplete="off" checked />
                                    <label class="btn" for="age1">
                                        بناء جديد
                                    </label>

                                    <input type="radio" class="btn-check" name="age" id="age2"
                                        autocomplete="off" checked />
                                    <label class="btn" for="age2">
                                        1-3
                                    </label>
                                    <input type="radio" class="btn-check" name="age" id="age3"
                                        autocomplete="off" checked />
                                    <label class="btn" for="age3">
                                        3-5
                                    </label>
                                    <input type="radio" class="btn-check" name="age" id="age4"
                                        autocomplete="off" checked />
                                    <label class="btn" for="age4">
                                        5-10
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="aqarType placeDirection">
                            <p>الأثاث</p>
                            <div class="btn-group d-flex justify-content-between" role="group"
                                aria-label="Basic radio toggle button group">
                                <div>
                                    <input type="radio" class="btn-check" name="furniture" id="non"
                                        autocomplete="off" checked />
                                    <label class="btn" for="non">
                                        غير مفروش
                                    </label>

                                    <input type="radio" class="btn-check" name="furniture" id="ya"
                                        autocomplete="off" />
                                    <label class="btn" for="ya">
                                        مفروش
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <figure class="aqar-photo">
                        <a href="#">
                            <img src="{{ asset('front-end/images/add-aqar.png') }}" />
                        </a>
                    </figure>
                </div>
                <div class="col-md-8">
                    <div class="featured-aqars pagination">
                        <div class="box">
                            <div class="row">
                                @foreach ($ads as $ad)
                                    @include('ad::front.ad-component')
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
@endsection


@push('custom-script')
    <script>
        let sellBtn = document.getElementById('sellBtn');
        let rentBtn = document.getElementById('rentBtn');
        const searchForm = {
            type: '',
            category: new Set(),
            prices: [],
            area: [],
            place: '',
            age: [],
            furniture: '',
        };

        const setFilters = () => {
            const searchParams = new URLSearchParams(location.search);
            for (const [key, value] of searchParams) {
                if (key == 'category[]') {
                    searchForm.category.add(value);
                } else
                    searchForm[key] = value;
            }
            setTypeFilter();
            setCategoryFilter();
        }
        const changeType = (type) => {
            searchForm.type = type;
            search();
        }
        const changeCategory = (selectedCategory) => {
            console.log(searchForm)
            searchForm.category.add(selectedCategory);
            search();
        }
        const search = () => {
            let newSearchParams = new URLSearchParams(searchForm);
            let url = `{{ route('front.aqar.index') }}?${newSearchParams.toString()}`;
            window.location.href = url;
        }
        const setTypeFilter = () => {
            if (searchForm.type == 'sell') {
                sellBtn.checked = true;
                rentBtn.checked = false;
            } else if (searchForm.type == 'rent') {
                rentBtn.checked = true;
                sellBtn.checked = false;
            }
        }
        const setCategoryFilter = () => {
            let categoryBtns = document.querySelectorAll('.categoryBtn');
            categoryBtns.forEach(btn => {
                if (searchForm.category.has(btn.value)) {
                    btn.checked = true;
                }
            })
        }
        setFilters();
    </script>
@endpush
