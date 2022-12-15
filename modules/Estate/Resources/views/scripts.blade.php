    <script>
        let oldCategory = "{{ old('estate.category') }}";
        let oldCity = "{{ old('estate.city') }}";
        let oldIsBuilding = "{{ old('is_building') }}";

        let categorySelect = document.getElementById('category-select');
        let citySelect = document.getElementById('city-select');
        let ageInput = document.getElementById('age-input');
        let bedroomInput = document.getElementById('bedroom-input');
        let furnitureInput = document.getElementById('furniture-input');
        let isBuildingInput = document.getElementById('is_building');
        if (oldCategory.length)
            getCategoryAttributes(oldCategory);

        if (oldCity.length)
            getCityNeighborhoods(oldCity)

        if (oldIsBuilding.length)
            checkIsBuilding(oldIsBuilding);

        categorySelect.onchange = event => {
            let selectedOption = categorySelect.selectedOptions[0];
            let isBuilding = parseInt(selectedOption.dataset.check);
            let categoryID = parseInt(selectedOption.value);
            isBuildingInput.value = isBuilding;
            getCategoryAttributes(categoryID);
            checkIsBuilding(isBuilding);
        }
        citySelect.onchange = event => {
            let selectedOption = citySelect.selectedOptions[0];
            let cityID = parseInt(selectedOption.value);
            getCityNeighborhoods(cityID);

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

        function getCityNeighborhoods(cityID) {
            let neighborhoodContainer = document.getElementById('neighborhood');
            neighborhoodContainer.classList.remove('hidden');
            fetch(`/api/v1/city/${cityID}/neighborhood`)
                .then((response) => response.json())
                .then((data) => {
                    let attributes = data.data;
                    let options = '<option></option>';
                    attributes.forEach((attribute, index) => {
                        options += `<option value="${attribute.id}">${attribute.name}</option>`;
                    });
                    neighborhoodContainer.innerHTML = ` <label for="neighborhood-select" class="form-label">الواجهة</label>
                        <select data-placeholder="Select your favorite actors" name="estate[neighborhood]"
                            class="tom-select w-full"> ${options} </select>
`;
                })

        }
    </script>
