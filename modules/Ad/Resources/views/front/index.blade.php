@extends('front-end.main')
@section('content')
    <section class="topSelectSearch">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <select id="order" class="js-states form-control" onchange="changeOrder()">
                        <option></option>
                        <option value="0">الاحدث الى الاقدم</option>
                        <option value="1"> الاقدم الى الاحدث</option>
                        <option value="2">المساحة - الأكبر إلي الأصغر</option>
                        <option value="3">المساحة - الأصغر إلي الأكبر</option>
                        <option value="4">البناء - الأقدم إلي الأحدث</option>
                    </select>
                </div>
                <div class="col-md-4 offset-md-1">
                    <div class="detectCountry d-flex">
                        <div class="search">
                            <button><i class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                        <div class="country">
                            <select id="country" class="js-states" onchange="getNeighborhoods()">
                                <option></option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}">{{ $city->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="destination">
                            <select id="neighborhood" class="js-states" onchange="changeNeighborhood()">
                                <option></option>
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
                                        <select id="lowestPrice" class="js-states priceSelect"
                                            onchange="removeLessPrices()">
                                            <option></option>
                                            @foreach ($filters['prices'][0]['values'] as $value)
                                                <option value="{{ $value }}">{{ $value }} ر.س</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="high">
                                        <label>أقل سعر</label>
                                        <select id="highestPrice" class="js-states priceSelect"
                                            onchange="removeHighestPrices()">
                                            <option></option>
                                            @foreach ($filters['prices'][1]['values'] as $value)
                                                <option value="{{ $value }}">{{ $value }} ر.س</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-sm-12">
                                    <input type="text" id="priceSlider" />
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
                                        <input type="checkbox" class="btn-check categoryBtn" name="btnradio1"
                                            id="type{{ $loop->index }}" autocomplete="off"
                                            onclick="changeArrayFilter('category_array',{{ $category->id }})"
                                            value="{{ $category->id }}" />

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
                                    @foreach ($filters['bedroom'][0]['values'] as $value)
                                        <input type="checkbox" class="btn-check bedroomBtn"
                                            id="btncheck{{ $loop->iteration }}" value="{{ $value }}"
                                            autocomplete="off" />
                                        <label class="btn" for="btncheck{{ $loop->iteration }}"
                                            onclick="changeArrayFilter('bedroom',{{ $value }})">{{ $value }}</label>
                                    @endforeach

                                </div>
                            </div>
                        </div>
                        <div class="budget">
                            <p>مساحة العقار</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="low">
                                        <label>أقل مساحة</label>
                                        <select id="lowestSize" class="js-states">
                                            <option></option>
                                            @foreach ($filters['area'][0]['values'] as $value)
                                                <option value="{{ $value }}">{{ $value }} متر</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="high">
                                        <label>أعلى مساحة</label>
                                        <select id="highestSize" class="js-states">
                                            <option></option>
                                            @foreach ($filters['area'][1]['values'] as $value)
                                                <option value="{{ $value }}">{{ $value }} متر</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-sm-12">
                                    <input type="text" id="areaSlider" />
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
                        <div class="aqarType placeDirection ageBuilding">
                            <p>عمر العقار</p>
                            <div class="btn-group d-flex justify-content-between" role="group"
                                aria-label="Basic radio toggle button group">
                                <div>
                                    @foreach ($filters['age'][0]['values'] as $ageFilter)
                                        <input type="radio" class="btn-check ageBtn" name="age"
                                            id="age{{ $loop->iteration }}" autocomplete="off"
                                            data-min="{{ $ageFilter['values'][0] }}"
                                            data-max="{{ $ageFilter['values'][1] }}" />
                                        <label class="btn" for="age{{ $loop->iteration }}">
                                            {{ $ageFilter['name'] }}
                                        </label>
                                    @endforeach

                                </div>
                            </div>
                        </div>

                        <div class="aqarType placeDirection">
                            <p>الأثاث</p>
                            <div class="btn-group d-flex justify-content-between" role="group"
                                aria-label="Basic radio toggle button group">
                                <div>
                                    <input type="radio" class="btn-check" name="furniture" id="nonFurnitureBtn"
                                        autocomplete="off" />
                                    <label class="btn furnitureBtn" for="non" onclick="changeFurniture(false)">
                                        غير مفروش
                                    </label>

                                    <input type="radio" class="btn-check" name="furniture" id="furnitureBtn"
                                        autocomplete="off" />
                                    <label class="btn furnitureBtn" for="ya" onclick="changeFurniture(true)">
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

@push('custom-style')
    <link rel="stylesheet" href="{{ asset('front-end/css/rSlider.min.css') }}">
    <style>
        .rs-container .rs-scale span {
            text-align: left;
        }

        .rs-container .rs-scale span:last-of-type ins {
            margin-right: -30px !important;
            margin-left: 0 !important;
        }

        .rs-container .rs-selected {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .rs-tooltip {
            border-color: var(--primary-color);
        }
    </style>
@endpush

@push('custom-script')
    <script src="{{ asset('front-end/js/rSlider.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.2.2/axios.min.js"
        integrity="sha512-QTnb9BQkG4fBYIt9JGvYmxPpd6TBeKp6lsUrtiVQsrJ9sb33Bn9s0wMQO9qVBFbPX3xHRAsBHvXlcsrnJjExjg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        const getOptionsValues = (target) => {
            let valuesSet = new Set();
            document.querySelectorAll(`${target} option`).forEach((option) => {
                if (option.value != "")
                    valuesSet.add(parseInt(option.value));

            })
            return Array.from(valuesSet);
        }
        let priceValues = getOptionsValues(".priceSelect");

        let lowestPriceOptions = document.querySelectorAll('#lowestPrice option');
        let highestPriceOptions = document.querySelectorAll('#highestPrice option');
        let lowestPriceSelect = document.querySelector('#lowestPrice');
        let highestPriceSelect = document.querySelector('#highestPrice');
        let lowestPriceValues = [];
        let highestPriceValues = [];
        lowestPriceSelect.value = priceValues[0];
        highestPriceSelect.value = priceValues[priceValues.length - 1];
        lowestPriceOptions.forEach((option) => {
            if (option.value != "")
                lowestPriceValues.push(parseInt(option.value));
        })
        highestPriceOptions.forEach((option) => {
            if (option.value != "")
                highestPriceValues.push(parseInt(option.value));
        })
        priceState = priceValues[0] + "," + priceValues[priceValues.length - 1];
        var priceSlider = new rSlider({
            target: '#priceSlider',
            values: priceValues,
            range: true,
            tooltip: true,
            scale: true,
            labels: true,
            set: priceState.split(','),
            onChange: (values) => {
                console.log('before', values)
                if (values == priceState)
                    return;
                console.log('after', values)
                priceState = values;
                values = values.split(',');
                if (lowestPriceSelect.value != values[0]) {
                    lowestPriceSelect.value = values[0];
                    document.getElementById('select2-lowestPrice-container').innerHTML = values[0] + "ر.س";
                    removeLessPrices(false);
                    return;
                }
                if (highestPriceSelect.value != values[1]) {
                    highestPriceSelect.value = values[1];
                    document.getElementById('select2-highestPrice-container').innerHTML = values[1] + "ر.س";
                    removeHighestPrices(false);
                    return;
                }
            }
        });
        var areaSlider = new rSlider({
            target: '#areaSlider',
            values: [2008, 2009, 2010, 2011, 2012, 2013, 2014, 2015, 2016],
            range: true,
            tooltip: true,
            scale: true,
            labels: true,
            set: [2010, 2013]
        });
        const removeLessPrices = (isSelectInput = true) => {
            let min = parseInt(lowestPriceSelect.value);
            let currentValue = highestPriceSelect.value
            returnToInitStatus(highestPriceValues, highestPriceSelect);
            document.querySelectorAll('#highestPrice option').forEach((option) => {
                if (parseInt(option.value) <= min) {
                    option.remove();
                }
            });
            highestPriceSelect.value = currentValue
            // if (isSelectInput)
            setPriceSliderValues(priceSlider)
        };
        const removeHighestPrices = (isSelectInput = true) => {
            let max = parseInt(highestPriceSelect.value);
            let currentValue = lowestPriceSelect.value
            returnToInitStatus(lowestPriceValues, lowestPriceSelect);
            document.querySelectorAll('#lowestPrice option').forEach((option) => {
                if (parseInt(option.value) >= max) {
                    option.remove();
                }
            })
            lowestPriceSelect.value = currentValue
            // if (isSelectInput)
            setPriceSliderValues(priceSlider)
        };
        const returnToInitStatus = (values, element) => {
            element.innerHTML = "";
            values.forEach((value) => {
                let option = document.createElement('option');
                option.value = value;
                option.innerHTML = value + "ر.س";
                element.appendChild(option);
            })
        }

        const setPriceSliderValues = (slider) => {
            console.log(parseInt(lowestPriceSelect.value));
            console.log(parseInt(highestPriceSelect.value));
            slider.setValues(parseInt(
                lowestPriceSelect.value), parseInt(highestPriceSelect.value));
        }
    </script>
    <script>
        let sellBtn = document.getElementById('sellBtn');
        let rentBtn = document.getElementById('rentBtn');
        let nonFurnitureBtn = document.getElementById('nonFurnitureBtn');
        let furnitureBtn = document.getElementById('furnitureBtn');
        let city = document.getElementById('country');
        let sortSelect = document.getElementById('order');
        let neighborhoodSelect = document.getElementById('neighborhood');
        const searchForm = {
            type: '',
            neighborhood: '',
            city: '',
            is_furniture: false,
            sort: "",
        };
        const searchFormArray = {
            category_array: [],
            prices: [],
            area: [],
            age: [],
            bedroom: [],
        }
        let ageButtons = document.querySelectorAll('.ageBtn');
        ageButtons.forEach(btn => {
            btn.addEventListener('click', changeAgeFilter);
        });
        const setFilters = () => {
            const searchParams = new URLSearchParams(decodeURI(location.search));
            for (const [key, value] of searchParams) {
                if (key.indexOf('[]') > -1) {
                    searchFormArray[key.replace('[]', '')].push(parseInt(value));
                } else
                    searchForm[key] = value;
            }
            console.log(searchForm)
            setTypeFilter();
            setCategoryFilter();
            setFurnitureFilter();
            setAgeFilter();
            setBedroomFilter();
            if (searchForm.city != "")
                setNeighborhood();
            setOrder();
        }
        /* chnage functions section*/
        const changeType = (type) => {
            searchForm.type = type;
            search();
        }
        const changeFurniture = (status) => {
            searchForm.is_furniture = !!status;
            search();
        }
        const changeArrayFilter = (arrayName, value) => {
            if (searchFormArray[arrayName].indexOf(value) > -1) {
                searchFormArray[arrayName] = searchFormArray[arrayName].filter(item => item != value);
            } else
                searchFormArray[arrayName].push(value);
            search();
        }

        function changeAgeFilter(event) {
            const buttonDataset = event.target.dataset;
            searchFormArray.age = [buttonDataset.min, buttonDataset.max];
            search();
        }
        const changeNeighborhood = () => {
            searchForm.neighborhood = neighborhoodSelect.value;
            searchForm.city = city.value;
            search();
        }
        const changeOrder = () => {
            searchForm.sort = sortSelect.value;
            search();
        }
        const search = () => {
            let url = `{{ route('front.aqar.index') }}?${convertArraysToSearch()}`;
            window.location.href = url;
        }

        /*set functions section*/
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
                if (searchFormArray.category_array.indexOf(parseInt(btn.value)) > -1) {
                    btn.checked = true;
                }
            })
        }
        const setFurnitureFilter = () => {
            if (searchForm.is_furniture == 'true') {
                furnitureBtn.checked = true;
                nonFurnitureBtn.checked = false;
            } else {
                nonFurnitureBtn.checked = true;
                furnitureBtn.checked = false;
            }
        }
        const setAgeFilter = () => {
            ageButtons.forEach(btn => {
                if (searchFormArray.age[0] == btn.dataset.min && searchFormArray.age[1] == btn.dataset.max) {
                    btn.checked = true;
                }
            })
        }
        const convertArraysToSearch = () => {
            let newSearchParams = new URLSearchParams(searchForm);
            for (const [key, value] of Object.entries(searchFormArray)) {
                value.forEach(val => {
                    newSearchParams.append(`${key}[]`, val);
                })
            }
            return newSearchParams.toString();
        }
        const setBedroomFilter = () => {
            let bedroomBtns = document.querySelectorAll('.bedroomBtn');
            bedroomBtns.forEach(btn => {
                if (searchFormArray.bedroom.indexOf(parseInt(btn.value)) > -1) {
                    btn.checked = true;
                }
            })
        }
        const setNeighborhood = () => {
            city.value = searchForm.city;
            getNeighborhoods();
        }
        const setOrder = () => {
            sortSelect.value = searchForm.sort;
        }

        /**/
        const getNeighborhoods = () => {
            let cityId = city.value;
            axios.get(`/api/v1/city/${cityId}/neighborhood`)
                .then((res) => res.data)
                .then(res => {
                    let neighborhoods = res.data;

                    neighborhoodSelect.innerHTML = '';
                    let option = document.createElement('option');
                    option.value = ' ';
                    option.innerText = 'اختر الحي';
                    neighborhoodSelect.appendChild(option);
                    neighborhoods.forEach(neighborhood => {
                        let option = document.createElement('option');
                        option.value = neighborhood.id;
                        option.innerText = neighborhood.name;
                        neighborhoodSelect.appendChild(option);
                    })
                    if (searchForm.neighborhood != "")
                        neighborhoodSelect.value = searchForm.neighborhood;
                })
        }
        setFilters();
    </script>
@endpush
