@extends('front-end.main')
@push('custom-style')
    <style>
        input[type=date] {
            text-align: right;
        }

        input[type="date"]:before {
            color: lightgrey;
            content: attr(placeholder) !important;
            margin-right: 0.5em;
        }
    </style>
@endpush

@section('content')
    <section class="addLicence aqar-property">
        <div class="container">
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <div class="licence">
                        <h2 class="text-center">
                            بيانات ملكية العقار
                        </h2>
                        <h3>الرجاء كتابة البيانات التالية لإرسالها للهيئة العامة للعقار</h3>
                        <div class="identity">

                            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="person-pills-tab" data-bs-toggle="pill"
                                        data-bs-target="#person-pills" type="button" role="tab"
                                        onclick="changeTab('person-pills')" aria-controls="person-pills"
                                        aria-selected="true">
                                        فرد
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="multiple-owners-pill-tab" data-bs-toggle="pill"
                                        onclick="changeTab('multiple-owners-pill')" data-bs-target="#multiple-owners-pill"
                                        type="button" role="tab" aria-controls="multiple-owners-pill"
                                        aria-selected="false">
                                        متعدد الملاك
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-company-tab" data-bs-toggle="pill"
                                        onclick="changeTab('pills-company')" data-bs-target="#pills-company" type="button"
                                        role="tab" aria-controls="pills-company" aria-selected="false">
                                        شركة
                                    </button>
                                </li>
                            </ul>
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="person-pills" role="tabpanel"
                                    aria-labelledby="person-pills-tab">
                                    <div class="first">
                                        <label>
                                            رقم الصك/السجل العيني
                                        </label>
                                        <input type="number"
                                            class="form-control @error('ownership.instrument_number') is-invalid @enderror"
                                            data-valid-name=" رقم الصك/السجل العيني" name="ownership[instrument_number]"
                                            id="national-id" data-min-length="3" data-max-length="20" data-type="numeric"
                                            placeholder="الرجاء كتابة رقم الصك"
                                            value="{{ old('ownership.instrument_number') }}" required min="0">
                                        <div class="invalid-feedback">
                                            @error('ownership.instrument_number')
                                                {{ $errors->first('ownership.instrument_number') }}
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="first">
                                        <label>رقم جوال المالك</label>
                                        <input type="number"
                                            class="form-control @error('ownership.phone') is-invalid @enderror"
                                            data-valid-name="رقم جوال المالك" name="ownership[phone]" id="license-number"
                                            data-min-length="8" data-max-length="10" data-regex="^(05|5)([0-9]{8})$"
                                            data-type="numeric" placeholder="رقم جوال مالك العقار"
                                            value="{{ old('ownership.phone') }}" required min="0">
                                        <div class="invalid-feedback">
                                            @error('ownership.phone')
                                                {{ $errors->first('ownership.phone') }}
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="first">
                                        <label>رقم هوية المالك</label>
                                        <input type="number"
                                            class="form-control @error('ownership.nationality_id') is-invalid @enderror"
                                            data-valid-name="رقم هوية المالك" name="ownership[nationality_id]"
                                            id="license-number" data-min-length="10" data-max-length="10"
                                            data-type="numeric" placeholder="رقم هوية المالك"
                                            value="{{ old('ownership.nationality_id') }}" required min="0">
                                        <div class="invalid-feedback">
                                            @error('ownership.nationality_id')
                                                {{ $errors->first('ownership.nationality_id') }}
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="first">
                                        <label>تاريخ ميلاد المالك</label>


                                        <input type="date" id=""
                                            class="form-control @error('ownership.birthday') is-invalid @enderror"
                                            data-valid-name="تاريخ ميلاد المالك" name="ownership[birthday]"
                                            data-type="date">
                                        <div class="invalid-feedback">
                                            @error('ownership.birthday')
                                                {{ $errors->first('ownership.birthday') }}
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                                <div class="tab-pane fade" id="multiple-owners-pill" role="tabpanel"
                                    aria-labelledby="multiple-owners-pill-tab">
                                    <div class="first">
                                        <label>رقم الصك/السجل العيني</label>
                                        <input type="number"
                                            class="form-control @error('ownership.instrument_number') is-invalid @enderror"
                                            name="ownership[instrument_number]" data-valid-name="رقم الصك/السجل العيني"
                                            data-min-length="3" data-max-length="20" data-type="numeric"
                                            id="national-id" placeholder="الرجاء كتابة رقم الصك"
                                            value="{{ old('ownership.instrument_number') }}" required min="0">
                                        <div class="invalid-feedback">
                                            @error('ownership.instrument_number')
                                                {{ $errors->first('ownership.instrument_number') }}
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="first">
                                        <label>رقم هوية أحد الملاك</label>
                                        <input type="number"
                                            class="form-control @error('ownership.other_id') is-invalid @enderror"
                                            name="ownership[other_id]" data-valid-name="رقم هوية أحد الملاك"
                                            data-min-length="10" data-max-length="10" data-type="numeric"
                                            id="national-id" placeholder="الرجاء كتابة رقم هوية أحد الملاك" required
                                            min="0">
                                        <div class="invalid-feedback">
                                            @error('ownership.other_id')
                                                {{ $errors->first('ownership.other_id') }}
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="first">
                                        <label>رقم هوية الوكيل</label>
                                        <input type="number"
                                            class="form-control @error('ownership.nationality_id') is-invalid @enderror"
                                            name="ownership[nationality_id]" data-valid-name="رقم هوية الوكيل"
                                            data-min-length="10" data-max-length="10" data-type="numeric"
                                            id="national-id" placeholder="الرجاء كتابة رقم هوية الوكيل" required
                                            min="0">
                                        <div class="invalid-feedback">
                                            @error('ownership.nationality_id')
                                                {{ $errors->first('ownership.nationality_id') }}
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="first">
                                        <label>رقم جوال الوكيل</label>
                                        <input type="number"
                                            class="form-control @error('ownership.phone') is-invalid @enderror"
                                            name="ownership[phone]" data-valid-name="رقم جوال الوكيل" data-min-length="8"
                                            data-max-length="10" data-regex="^(05|5)([0-9]{8})$" data-type="numeric"
                                            id="phone" placeholder="الرجاء كتابة رقم جوال الوكيل" required
                                            min="0">
                                        <div class="invalid-feedback">
                                            @error('ownership.phone')
                                                {{ $errors->first('ownership.phone') }}
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="first">
                                        <label>تاريخ ميلاد الوكيل</label>

                                        <input type="date" id=""
                                            class="form-control  @error('ownership.birthday') is-invalid @enderror"
                                            name="ownership[birthday]" data-valid-name="تاريخ ميلاد الوكيل"
                                            data-type="date" placeholder="الرجاء كتابة تاريخ ميلاد الوكيل">
                                        <div class="invalid-feedback">
                                            @error('ownership.birthday')
                                                {{ $errors->first('ownership.birthday') }}
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                                <div class="tab-pane fade" id="pills-company" role="tabpanel"
                                    aria-labelledby="pills-company-tab">
                                    <div class="first">
                                        <label>رقم الصك/السجل العيني</label>
                                        <input type="number"
                                            class="form-control @error('ownership.instrument_number') is-invalid @enderror"
                                            name="ownership[instrument_number]" data-valid-name="رقم الصك/السجل العيني"
                                            data-min-length="3" data-max-length="20" data-type="numeric"
                                            id="national-id" placeholder="الرجاء كتابة رقم الصك" required min="0">
                                        <div class="invalid-feedback">
                                            @error('ownership.instrument_number')
                                                {{ $errors->first('ownership.instrument_number') }}
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="first">
                                        <label>الرقم الموحد/رقم السجل التجاري</label>
                                        <input type="number"
                                            class="form-control @error('ownership.other_id') is-invalid @enderror"
                                            name="ownership[other_id]" data-valid-name="الرقم الموحد/رقم السجل التجاري"
                                            data-min-length="10" data-max-length="10" data-type="numeric"
                                            id="national-id" placeholder="الرجاء كتابة الرقم الموحد/رقم السجل التجاري"
                                            required min="0">
                                        <div class="invalid-feedback">
                                            @error('ownership.other_id')
                                                {{ $errors->first('ownership.other_id') }}
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="first">
                                        <label>رقم هوية الوكيل</label>
                                        <input type="number"
                                            class="form-control @error('ownership.nationality_id') is-invalid @enderror"
                                            name="ownership[nationality_id]" data-valid-name="رقم هوية الوكيل"
                                            data-min-length="10" data-max-length="10" data-type="numeric"
                                            id="national-id" placeholder="الرجاء كتابة رقم هوية الوكيل" required
                                            min="0">
                                        <div class="invalid-feedback">
                                            @error('ownership.nationality_id')
                                                {{ $errors->first('ownership.nationality_id') }}
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="first">
                                        <label>رقم جوال الوكيل</label>
                                        <input type="number"
                                            class="form-control @error('ownership.phone') is-invalid @enderror"
                                            name="ownership[phone]" data-valid-name="رقم جوال الوكيل" data-min-length="8"
                                            data-max-length="10" data-regex="^(05|5)([0-9]{8})$" data-type="numeric"
                                            id="phone" placeholder="الرجاء كتابة رقم جوال الوكيل" required
                                            min="0">
                                        <div class="invalid-feedback">
                                            @error('ownership.phone')
                                                {{ $errors->first('ownership.phone') }}
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="first">
                                        <label>تاريخ ميلاد الوكيل</label>

                                        <input type="date" id=""
                                            class="form-control @error('ownership.birthday') is-invalid @enderror"
                                            name="ownership[birthday]" data-valid-name="تاريخ ميلاد الوكيل"
                                            data-type="date" placeholder="الرجاء كتابة تاريخ ميلاد الوكيل">
                                        <div class="invalid-feedback">
                                            @error('ownership.birthday')
                                                {{ $errors->first('ownership.birthday') }}
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>

                </div>
                <div class="col-md-12">
                    <button class="continue" onclick="return validateForm()">استمرار</button>
                    <div class="clear"></div>
                </div>
                <form id="submitForm" action="{{ route('front.ad-license.ownership-data.store') }}" method="POST">
                    @csrf
                </form>
            </div>
        </div>
    </section>
@endsection
@push('custom-script')
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="{{ asset('front-end/js/moment-hijri.js') }}"></script>
    <script>
        var hajriDateInput = document.getElementById('hajriDateInput');

        hajriDateInput.addEventListener('focus', function() {
            var datePicker = document.createElement('div');
            datePicker.classList.add('hajri-datepicker');

            var currentDate = moment().locale('ar-sa');
            var selectedDate = null;

            renderCalendar();

            function renderCalendar() {
                datePicker.innerHTML = '';

                // Month and year header
                var header = document.createElement('div');
                header.classList.add('header');

                var previousMonthButton = document.createElement('button');
                previousMonthButton.innerHTML = '&lt;';
                previousMonthButton.addEventListener('click', showPreviousMonth);

                var nextMonthButton = document.createElement('button');
                nextMonthButton.innerHTML = '&gt;';
                nextMonthButton.addEventListener('click', showNextMonth);

                var monthYearText = document.createElement('span');
                monthYearText.innerHTML = currentDate.format('iMMMM iYYYY');

                header.appendChild(previousMonthButton);
                header.appendChild(monthYearText);
                header.appendChild(nextMonthButton);

                datePicker.appendChild(header);

                // Days of the month
                var daysContainer = document.createElement('div');
                daysContainer.classList.add('days-container');

                var daysOfWeek = moment.weekdaysMin(true);
                for (var i = 0; i < daysOfWeek.length; i++) {
                    var dayOfWeek = document.createElement('div');
                    dayOfWeek.classList.add('day-of-week');
                    dayOfWeek.innerHTML = daysOfWeek[i];
                    daysContainer.appendChild(dayOfWeek);
                }

                var firstDayOfMonth = moment(currentDate).startOf('iMonth').startOf('week');
                var lastDayOfMonth = moment(currentDate).endOf('iMonth').endOf('week');

                var currentDateIterator = moment(firstDayOfMonth);
                while (currentDateIterator.isSameOrBefore(lastDayOfMonth)) {
                    var dayOfMonth = document.createElement('div');
                    dayOfMonth.classList.add('day-of-month');
                    dayOfMonth.innerHTML = currentDateIterator.format('iD');

                    if (currentDateIterator.isSame(selectedDate, 'day')) {
                        dayOfMonth.classList.add('selected');
                    }

                    dayOfMonth.addEventListener('click', selectDate);

                    if (!currentDateIterator.isSame(currentDate, 'iMonth')) {
                        dayOfMonth.classList.add('other-month');
                    }

                    daysContainer.appendChild(dayOfMonth);

                    currentDateIterator.add(1, 'day');
                }

                datePicker.appendChild(daysContainer);

                hajriDateInput.parentNode.insertBefore(datePicker, hajriDateInput.nextSibling);
            }

            function showPreviousMonth() {
                currentDate.subtract(1, 'iMonth');
                renderCalendar();
            }

            function showNextMonth() {
                currentDate.add(1, 'iMonth');
                renderCalendar();
            }

            function selectDate(event) {
                var selectedDay = parseInt(event.target.innerHTML, 10);
                selectedDate = moment(currentDate).date(selectedDay);

                hajriDateInput.value = selectedDate.format('iD-iM-iYYYY');

                renderCalendar();
                hideDatePicker();
            }

            function hideDatePicker() {
                hajriDateInput.parentNode.removeChild(datePicker);
            }
        });
    </script> --}}
    <script>
        let tabs = [
            'person-pills',
            'multiple-owners-pill',
            'pills-company'
        ];
        let currentTab = 'person-pills';

        function changeTab(tab) {
            currentTab = tab;
            console.log(tab);
        }

        function validateForm() {
            let inputs = document.querySelectorAll(`#${currentTab} input`);
            let valid = true;
            inputs.forEach(input => {
                if (input.value === '') {
                    input.classList.add('is-invalid');
                    valid = false;
                    input.nextElementSibling.innerHTML = input.getAttribute('data-valid-name') +
                        ' مطلوب';
                    return;
                } else {
                    input.classList.remove('is-invalid');
                }
                if (input.getAttribute('data-type') == 'numeric') {

                    let minLength = input.getAttribute('data-min-length');
                    let maxLength = input.getAttribute('data-max-length');
                    let value = input.value;
                    if (value.length < minLength || value.length > maxLength) {
                        input.classList.add('is-invalid');
                        valid = false;
                        input.nextElementSibling.innerHTML = 'الرجاء كتابة ' + input.getAttribute(
                                'data-valid-name') +
                            ' بين ' + minLength + ' و ' + maxLength + ' رقم';
                        return;
                    } else {
                        input.classList.remove('is-invalid');
                    }
                }
                console.log(input.getAttribute('data-regex'));
                if (input.getAttribute('data-regex') != null) {
                    let regex = new RegExp(input.getAttribute('data-regex'));
                    let value = input.value;
                    if (!regex.test(value)) {
                        input.classList.add('is-invalid');
                        valid = false;
                        input.nextElementSibling.innerHTML = 'الرجاء كتابة ' + input.getAttribute(
                                'data-valid-name') +
                            ' بالصيغة المطلوبة';
                        return;
                    } else {
                        input.classList.remove('is-invalid');
                    }
                }
            });
            if (document.querySelectorAll(`#${currentTab} .is-invalid`).length == 0) {
                inputs.forEach(input => {
                    let name = input.getAttribute('name');
                    let value = input.value;
                    let newInput = document.createElement('input');
                    newInput.setAttribute('type', 'hidden');
                    newInput.setAttribute('name', name);
                    newInput.setAttribute('value', value);
                    document.getElementById('submitForm').appendChild(newInput);
                });
                if (currentTab == 'person-pills') {
                    let newInput = document.createElement('input');
                    newInput.setAttribute('type', 'hidden');
                    newInput.setAttribute('name', 'ownership[type]');
                    newInput.setAttribute('value', 'individual');
                    document.getElementById('submitForm').appendChild(newInput);
                }
                if (currentTab == 'multiple-owners-pill') {
                    let newInput = document.createElement('input');
                    newInput.setAttribute('type', 'hidden');
                    newInput.setAttribute('name', 'ownership[type]');
                    newInput.setAttribute('value', 'multi_owners');
                    document.getElementById('submitForm').appendChild(newInput);
                }
                if (currentTab == 'pills-company') {
                    let newInput = document.createElement('input');
                    newInput.setAttribute('type', 'hidden');
                    newInput.setAttribute('name', 'ownership[type]');
                    newInput.setAttribute('value', 'company');
                    document.getElementById('submitForm').appendChild(newInput);
                }
                document.getElementById('submitForm').submit();
            }
        }
    </script>
@endpush
