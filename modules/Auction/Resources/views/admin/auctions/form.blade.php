
<div class="input-form">
    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
        {{ __('validation.attributes.name') }}
        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
    </label>
    <input id="validation-form-1" type="text" name="estate[title]" class="form-control" placeholder="" minlength="3"
        maxlength="120" value="{{ isset($auction) ? $auction->estate->title : old('estate.title') }}" required>
    @error('estate.title')
        <div class="pristine-error text-danger mt-2">{{ $errors->first('estate.title') }}</div>
    @enderror
</div>
<div class="input-form">
    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
        {{ __('validation.attributes.address') }}
        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
    </label>
    <input id="validation-form-1" type="text" name="estate[address]" class="form-control" placeholder=""
        minlength="3" maxlength="120" value="{{ isset($auction) ? $auction->estate->address : old('estate.address') }}"
        required>
    @error('estate.address')
        <div class="pristine-error text-danger mt-2">{{ $errors->first('estate.address') }}</div>
    @enderror
</div>
<div class="input-form">
    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
        {{ __('validation.attributes.area') }}
        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
    </label>
    <input id="validation-form-1" type="number" name="estate[area]" class="form-control" placeholder="" min="1"
        value="{{ isset($auction) ? $auction->estate->area : old('estate.area') }}" required>
    @error('estate.area')
        <div class="pristine-error text-danger mt-2">{{ $errors->first('estate.area') }}</div>
    @enderror
</div>
@if (request()->routeIs('dashboard.auction.create'))
    <div class="input-form">
        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
            {{ __('validation.attributes.initial_price') }}
            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
        </label>
        <input id="validation-form-1" type="number" name="initial_price" class="form-control" placeholder=""
            min="1" value="{{ isset($auction) ? $auction->initial_price : old('initial_price') }}" required>
        @error('initial_price')
            <div class="pristine-error text-danger mt-2">{{ $errors->first('initial_price') }}</div>
        @enderror
    </div>

    <div class="input-form">
        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
            {{ __('validation.attributes.end_at') }}
            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
        </label>
        <input id="validation-form-1" type="date" name="end_at" class="form-control" placeholder="" min="1"
            value="{{ isset($auction) ? $auction->end_at : old('end_at') }}" required>
        @error('end_at')
            <div class="pristine-error text-danger mt-2">{{ $errors->first('end_at') }}</div>
        @enderror
    </div>
@endif
<div class="input-form">
    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
        {{ __('validation.attributes.description') }}
        {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
    </label>
    <textarea id="update-profile-form-5" name="estate[description]" class="form-control" placeholder="" required>{{ isset($auction) ? $auction->estate->description : old('estate.description') }}</textarea>
    @error('estate.description')
        <div class="pristine-error text-danger mt-2">{{ $errors->first('estate.description') }}</div>
    @enderror
</div>
@if (request()->routeIs('dashboard.auction.create'))
    <div class="input-form">
        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
            {{ __('validation.attributes.media') }}
            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
        </label>
        <input id="validation-form-1" type="file" name="media[]" class="form-control"
            accept="image/jpg,image/png,image/jpeg,video/mp4,video/ogg,video/mpeg" multiple required>
        @error('media')
            <div class="pristine-error text-danger mt-2">{{ $errors->first('media') }}</div>
        @enderror
        @error('media.*')
            <div class="pristine-error text-danger mt-2">{{ $errors->first('media.*') }}</div>
        @enderror
    </div>
@endif
<div class="mt-3">
    <label for="category-select" class="form-label">{{ __('validation.attributes.category') }}</label>
    <select data-placeholder="Select your favorite actors" name="estate[category]" class="tom-select w-full"
        id="category-select">
        <option value=""></option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" data-check="{{ $category->is_building }}"
                @isset($auction){{ $auction->estate->category_id = $category->id ? 'selected' : '' }}@endisset>
                {{ $category->name }}</option>
        @endforeach
    </select>
    @error('estate.category')
        <div class="pristine-error text-danger mt-2">{{ $errors->first('estate.category') }}</div>
    @enderror
</div>
<div class="mt-3">
    <label for="city-select" class="form-label">{{ __('validation.attributes.city') }}</label>
    <select data-placeholder="Select your favorite actors" name="estate[city]" class="tom-select w-full"
        id="city-select">
        <option value=""></option>
        @foreach ($cities as $city)
            <option value="{{ $city->id }}"
                @isset($auction){{ $auction->estate->city_id = $city->id ? 'selected' : '' }}@endisset>
                {{ $city->name }}</option>
        @endforeach
    </select>
    @error('estate.city')
        <div class="pristine-error text-danger mt-2">{{ $errors->first('estate.city') }}</div>
    @enderror
</div>


<input type="hidden" name="is_building" id="is_building" />
@if (isset($auction) && $auction->estate->is_building)
    <div class="input-form " id="bedroom-input">
        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
            {{ __('validation.attributes.bedroom') }}
            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
        </label>
        <input id="validation-form-1" type="number" name="estate[bedroom]" class="form-control" placeholder=""
            min="1" value="{{ isset($auction) ? $auction->estate->bedroom : old('estate.bedroom') }}"
            required>
        @error('estate.bedroom')
            <div class="pristine-error text-danger mt-2">{{ $errors->first('estate.bedroom') }}</div>
        @enderror
    </div>
    <div class="grid grid-cols-3 gap-2 permissions mt-4 " id="furniture-input">
        <div class="w-40">
            <label>{{ __('validation.attributes.is_furniture') }}</label>
            <div class="form-switch mt-2">
                <input type="hidden" name="estate[is_furniture]" value="0" />
                <input type="checkbox" name="estate[is_furniture]" class="form-check-input" value="1"
                    @isset($auction)
                                        {{ $auction->estate->is_furniture ? 'checked' : '' }}
                                    @endisset>
            </div>
        </div>
    </div>
    <div class="input-form " id="age-input">
        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
            {{ __('validation.attributes.age') }}
            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
        </label>
        <input id="validation-form-1" type="number" name="estate[age]" class="form-control" placeholder=""
            min="1" value="{{ isset($auction) ? $auction->estate->age : old('estate.age') }}" required>
        @error('estate.age')
            <div class="pristine-error text-danger mt-2">{{ $errors->first('estate.age') }}</div>
        @enderror
    </div>
@else
    <div class="input-form hidden" id="bedroom-input">
        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
            {{ __('validation.attributes.bedroom') }}
            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
        </label>
        <input id="validation-form-1" type="number" name="estate[bedroom]" class="form-control" placeholder=""
            min="1" value="{{ isset($auction) ? $auction->estate->bedroom : old('estate.bedroom') }}"
            required>
        @error('estate.bedroom')
            <div class="pristine-error text-danger mt-2">{{ $errors->first('estate.bedroom') }}</div>
        @enderror
    </div>
    <div class="grid grid-cols-3 gap-2 permissions mt-4 hidden" id="furniture-input">
        <div class="w-40">
            <label>{{ __('validation.attributes.is_furniture') }}</label>
            <div class="form-switch mt-2">
                <input type="hidden" name="estate[is_furniture]" value="0" />
                <input type="checkbox" name="estate[is_furniture]" class="form-check-input" value="1"
                    @isset($auction)
                                        {{ $auction->estate->is_furniture ? 'checked' : '' }}
                                    @endisset>
            </div>
        </div>
    </div>
    <div class="input-form hidden" id="age-input">
        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
            {{ __('validation.attributes.age') }}
            {{-- <span class="sm:ml-auto mt-1 sm:mt-0 text-xs text-slate-500">Required, at least 3 characters</span> --}}
        </label>
        <input id="validation-form-1" type="number" name="estate[age]" class="form-control" placeholder=""
            min="1" value="{{ isset($auction) ? $auction->estate->age : old('estate.age') }}" required>
        @error('estate.age')
            <div class="pristine-error text-danger mt-2">{{ $errors->first('estate.age') }}</div>
        @enderror
    </div>
@endif
<div id="details">
    @isset($auction)
        @foreach ($auction->estate->details as $key => $detail)
            @if ($detail->attribute->type == 'number')
                <div class="input-form ">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        {{ $detail->attribute->name }}
                    </label>
                    <input type="hidden" name="details[{{ $key }}][attribute]"
                        value="{{ $detail->attribute->id }}" />
                    <input id="validation-form-1" type="number" name="details[{{ $key }}][value]"
                        class="form-control" placeholder="" min="1" value="{{ $detail->value['value'] }}"
                        required>
                </div>
            @endif
            @if ($detail->attribute->type == 'string')
                <div class="input-form ">
                    <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                        {{ $detail->attribute->name }}
                    </label>
                    <input type="hidden" name="details[{{ $key }}][attribute]"
                        value="{{ $detail->attribute->id }}" />
                    <input id="validation-form-1" type="text" name="details[{{ $key }}][value]"
                        class="form-control" placeholder="" min="1" value="{{ $detail->value['value'] }}"
                        required>
                </div>
            @endif
            @if ($detail->attribute->type == 'radio' || $detail->attribute->type == 'select')
                <div class="mt-3">
                    <label for="city-select" class="form-label"> {{ $detail->attribute->name }}</label>
                    <input type="hidden" name="details[{{ $key }}][attribute]"
                        value="{{ $detail->attribute->id }}" />
                    <select data-placeholder="Select your favorite actors" name="details[{{ $key }}][value]"
                        class="tom-select w-full">

                        @foreach ($detail->attribute->values as $value)
                            <option value="{{ $value->id }}" {{ $value->id == $detail->estate_attribute_value_id?"selected":"" }}>
                                {{ $value->value }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        @endforeach
    @endisset
</div>
@isset($auction)
    <input type="hidden" id="lat" name="estate[lat]" value="{{ $auction->estate->lat }}" />
    <input type="hidden" id="long" name="estate[long]" value="{{ $auction->estate->long }}" />
@else
    <input type="hidden" id="lat" name="estate[lat]" value="21.492500" />
    <input type="hidden" id="long" name="estate[long]" value="39.177570" />
@endisset
<div class="row" style="height:400px">
    <input id="pac-input" class="controls" type="text" placeholder="Search Box" />
    <div id="map" style="height:100%"></div>
</div>

{{-- <div class="grid grid-cols-2 gap-2 permissions mt-4">
    <div class="w-50">
        @if (isset($category))
            <div class="row">
                <img src="{{ asset($category->icon) }}" class="mb-3" style="width:200px;height:200px;"
                    id="icon_preview" />
            </div>
        @else
            <div class="row">
                <img src="" class="mb-3" style="width:200px;height:200px;" id="icon_preview" />
            </div>
        @endif
        <div class="form-group row">
            <label for="icon" class="col-md-2 col-form-label">{{ __('validation.attributes.icon') }}</label>
            <div class="col-md-10">
                <input class="form-control @error('icon') is-invalid @enderror" type="file" accept="image/*"
                    id="icon_input" name="icon">
                @error('image')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    </div>
    <div class="w-50">
        @if (isset($category))
            <div class="row">
                <img src="{{ asset($category->background) }}" class="mb-3" style="width:200px;height:200px"
                    id="back_preview" />
            </div>
        @else
            <div class="row">
                <img src="" class="mb-3" style="width:200px;height:200px" id="back_preview" />
            </div>
        @endif
        <div class="form-group row">
            <label for="background"
                class="col-md-2 col-form-label">{{ __('validation.attributes.background') }}</label>
            <div class="col-md-10">
                <input class="form-control @error('background') is-invalid @enderror" type="file" accept="image/*"
                    id="back_input" name="background">
                @error('image')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    </div>
</div> --}}




@push('scriptsStack')
    <script async
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSji4f8rxgtuD-JnkBgm4jrIUaXkFDyCw&callback=initAutocomplete&v=weekly&libraries=places">
    </script>
    <script>
        let oldCategory = "{{ old('estate.category') }}";
        let oldIsBuilding = "{{ old('is_building') }}"
        if (oldCategory.length)
            getCategoryAttributes(oldCategory);

        if (oldIsBuilding.length)
            checkIsBuilding(oldIsBuilding);

        function initAutocomplete() {
            let long = document.getElementById('long');
            let lat = document.getElementById('lat');
            let center = {
                lat: 24.774265,
                lng: 46.738586,
            }

            if (long != null && lat != null) {
                lat = lat.value;
                long = long.value;
                center = {};

                lat = parseFloat(lat);
                long = parseFloat(long);
                center = {
                    lat: lat,
                    lng: long,
                }
            }
            const map = new google.maps.Map(document.getElementById("map"), {
                center,
                zoom: 13,
                mapTypeId: "roadmap",
            });
            // Create the search box and link it to the UI element.
            const input = document.getElementById("pac-input");
            const searchBox = new google.maps.places.SearchBox(input);
            let marker = null;
            placeMarker(center);
            map.controls[google.maps.ControlPosition.TOP_LEFT].push(input);
            // Bias the SearchBox results towards current map's viewport.
            map.addListener("bounds_changed", () => {
                searchBox.setBounds(map.getBounds());
            });
            google.maps.event.addListener(map, 'click', function(event) {
                placeMarker(event.latLng);
            });
            let markers = [];

            // Listen for the event fired when the user selects a prediction and retrieve
            // more details for that place.
            searchBox.addListener("places_changed", () => {
                const places = searchBox.getPlaces();

                if (places.length == 0) {
                    return;
                }

                // Clear out the old markers.
                markers.forEach((marker) => {
                    marker.setMap(null);
                });
                markers = [];

                // For each place, get the icon, name and location.
                const bounds = new google.maps.LatLngBounds();

                places.forEach((place) => {
                    if (!place.geometry || !place.geometry.location) {
                        console.log("Returned place contains no geometry");
                        return;
                    }

                    // const icon = {
                    //     url: place.icon,
                    //     size: new google.maps.Size(71, 71),
                    //     origin: new google.maps.Point(0, 0),
                    //     anchor: new google.maps.Point(17, 34),
                    //     scaledSize: new google.maps.Size(25, 25),
                    // };

                    // Create a marker for each place.
                    // markers.push(
                    //     new google.maps.Marker({
                    //         map,
                    //         icon,
                    //         title: place.name,
                    //         position: place.geometry.location,
                    //     })
                    // );
                    placeMarker(place.geometry.location);
                    if (place.geometry.viewport) {
                        // Only geocodes have viewport.
                        bounds.union(place.geometry.viewport);
                    } else {
                        bounds.extend(place.geometry.location);
                    }
                });
                map.fitBounds(bounds);
            });

            function placeMarker(location) {

                if (marker != null)
                    marker.setMap(null);

                // console.log(location.lat());
                marker = new google.maps.Marker({
                    position: location,
                    map: map,
                });
                long = document.getElementById('long');
                lat = document.getElementById('lat');

                if (typeof location.lat == "function") {
                    long.value = location.lng();
                    lat.value = location.lat();
                } else {
                    long.value = location.lng;
                    lat.value = location.lat;
                }

                map.setCenter(location);
            }
        }

        window.initAutocomplete = initAutocomplete;

        let categorySelect = document.getElementById('category-select');
        let ageInput = document.getElementById('age-input');
        let bedroomInput = document.getElementById('bedroom-input');
        let furnitureInput = document.getElementById('furniture-input');
        let isBuildingInput = document.getElementById('is_building');
        categorySelect.onchange = event => {
            let selectedOption = categorySelect.selectedOptions[0];
            let isBuilding = parseInt(selectedOption.dataset.check);
            let categoryID = parseInt(selectedOption.value);
            isBuildingInput.value = isBuilding;
            getCategoryAttributes(categoryID);
            checkIsBuilding(isBuilding);

        }

        function checkIsBuilding(isBuilding) {
            if (isBuilding) {
                ageInput.classList.remove('hidden');
                bedroomInput.classList.remove('hidden');
                furnitureInput.classList.remove('hidden');
            } else {
                ageInput.classList.add('hidden');
                bedroomInput.classList.add('hidden');
                furnitureInput.classList.add('hidden');
            }
        }

        function getCategoryAttributes(categoryID) {
            let attributesContainer = document.getElementById('details');
            fetch(`/api/v1/category/${categoryID}/attributes`)
                .then((response) => response.json())
                .then((data) => {
                    let attributes = data.data;
                    let attributeContent = '';
                    attributesContainer.innerHTML = '';
                    attributes.forEach((attribute, index) => {
                        attributeContent = '';
                        if (attribute.type == 'number')
                            attributeContent = generateNumberInput(attribute, index);
                        if (attribute.type == "string")
                            attributeContent = generateStringInput(attribute, index);
                        if (attribute.type == 'radio')
                            attributeContent = generateRadioInput(attribute, index);
                        if (attribute.type == "select")
                            attributeContent = generateSelectInput(attribute, index);
                        attributesContainer.innerHTML += attributeContent;
                    });
                })

        }

        function generateRadioInput(attribute, index) {
            let options = '';
            attribute.values.forEach((value) => {
                options += `<option value="${value.id}">${value.name}</option>`;
            })
            return `<div class="mt-3">
                        <label for="city-select" class="form-label">${attribute.name}</label>
                        <input type="hidden" name="details[${index}][attribute]" value="${attribute.id}" />
                        <select data-placeholder="Select your favorite actors" name="details[${index}][value]"
                            class="tom-select w-full"> ${options} </select>
                    </div>`;
        }

        function generateStringInput(attribute, index) {
            return `<div class="input-form ">
                        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                            ${attribute.name}
                        </label>
                        <input type="hidden" name="details[${index}][attribute]" value="${attribute.id}" />
                        <input id="validation-form-1" type="text" name="details[${index}][value]" class="form-control"
                            placeholder="" min="1" required>
                    </div>
                    `
        }

        function generateSelectInput(attribute, index) {

            let options = '';
            attribute.values.forEach((value) => {
                options += `<option value="${value.id}">${value.name}</option>`;
            })
            return `<div class="mt-3">
                        <label for="city-select" class="form-label">${attribute.name}</label>
                        <input type="hidden" name="details[${index}][attribute]" value="${attribute.id}" />
                        <select data-placeholder="Select your favorite actors" name="details[${index}][value]"
                            class="tom-select w-full"> ${options} </select>
                    </div>`;
        }

        function generateNumberInput(attribute, index) {
            return `<div class="input-form ">
                        <label for="validation-form-1" class="form-label w-full flex flex-col sm:flex-row">
                            ${attribute.name}
                        </label>
                        <input type="hidden" name="details[${index}][attribute]" value="${attribute.id}" />
                        <input id="validation-form-1" type="number" name="details[${index}][value]" class="form-control"
                            placeholder="" min="1" required>
                    </div>
                    `
        }
    </script>
@endpush
