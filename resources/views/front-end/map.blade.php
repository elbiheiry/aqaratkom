<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div id="map" style="width:100%;height:400px;"></div>
    <script async
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSji4f8rxgtuD-JnkBgm4jrIUaXkFDyCw&callback=initAutocomplete&v=weekly&libraries=places">
    </script>
    <script>
        const SAUDI_ARABA_BOUNDS = {
            north: 32.0,
            south: 16.0,
            west: 34.0,
            east: 55.0,
        };

        function initAutocomplete() {

            let center = {
                lat: 24.774265,
                lng: 46.738586,
            }



            const map = new google.maps.Map(document.getElementById("map"), {
                center,
                zoom: 13,
                mapTypeId: "roadmap",
                restriction: {
                    latLngBounds: SAUDI_ARABA_BOUNDS,
                    strictBounds: false,
                },

            });
            // Create the search box and link it to the UI element.
            let marker = null;
            placeMarker(center);
            // Bias the SearchBox results towards current map's viewport.

            google.maps.event.addListener(map, 'click', function(event) {
                placeMarker(event.latLng);
            });
            let markers = [];

            // Listen for the event fired when the user selects a prediction and retrieve
            // more details for that place.
            new google.maps.Marker({
                position: {
                    lat: 24.574265,
                    lng: 46.538586,
                },
                label: "1",
                map: map,
                icon: "{{ asset('front-end/map-markers/selectedMarkerVerify.svg') }}"
            });

            function placeMarker(location) {

                if (marker != null)
                    marker.setMap(null);

                // console.log(location.lat());
                marker = new google.maps.Marker({
                    position: location,
                    map: map,
                    icon: "{{ asset('icons_map/home.svg') }}"
                });
                long = document.getElementById('long');
                lat = document.getElementById('lat');

                // if (typeof location.lat == "function") {
                //     long.value = location.lng();
                //     lat.value = location.lat();
                // } else {
                //     long.value = location.lng;
                //     lat.value = location.lat;
                // }

                map.setCenter(location);
            }
        }

        window.initAutocomplete = initAutocomplete;
    </script>

</body>

</html>
