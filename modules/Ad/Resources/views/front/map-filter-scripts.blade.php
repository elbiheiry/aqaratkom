    <script src="https://unpkg.com/@googlemaps/markerclusterer/dist/index.min.js"></script>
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
        let markerCluster;
        const infoWindowTemplate = (ad) => {
            return `<div class="mapFilter"><div class="photo"><img src="${ad.estate.media[0].url}"></div><div class="words"><h2>${ad.estate.title}</h2><h2 class="location">${ad.estate.address}</h2><h2 class="size">${ad.estate.area} متر</h2><h2 class="time">${ad.accepted_at}</h2><h2 class="price"> ${ad.price} رس</h2></div></div><ul class="d-flex mapLinks"><li><a href="https://wa.me/${ad.phone}">واتساب <img src="{{ asset('front-end/images/icons/whatsapp.svg') }}"></a></li><li><a href="#">حجز موعد <i class="fa-solid fa-calendar-days"></i></a></li><li><a href="tel:${ad.phone}">اتصل بنا <i class="fa-solid fa-phone-volume"></i></a></li></ul>`
        }
        let map;
        let infowindow;
        const dependableIcon = "{{ asset('front-end/map-markers/selectedMarkerVerify.svg') }}";
        const undependableIcon = "{{ asset('front-end/map-markers/selectedMarker.svg') }}";

        function initAutocomplete() {
            let center = {
                lat: 24.774265,
                lng: 46.738586,
            }
            map = new google.maps.Map(document.getElementById("map"), {
                center,
                zoom: 13,
                mapTypeId: "roadmap",
                // restriction: {
                //     latLngBounds: SAUDI_ARABA_BOUNDS,
                //     strictBounds: false,
                // },
            });
            markerCluster = new markerClusterer.MarkerClusterer({
                map,
                renderer: {
                    render: clusterIconRenderer
                },
            });
            infowindow = new google.maps.InfoWindow();

            map.addListener("bounds_changed", _.debounce(onBoundsChangedHandler, 1000));
        }
        async function postData(url = '', data = {}) {
            // Default options are marked with *
            const response = await fetch(url, {
                method: 'POST', // *GET, POST, PUT, DELETE, etc.
                mode: 'cors', // no-cors, *cors, same-origin
                cache: 'no-cache', // *default, no-cache, reload, force-cache, only-if-cached
                credentials: 'same-origin', // include, *same-origin, omit
                headers: {
                    'Content-Type': 'application/json'
                    // 'Content-Type': 'application/x-www-form-urlencoded',
                },
                redirect: 'follow', // manual, *follow, error
                referrerPolicy: 'no-referrer', // no-referrer, *no-referrer-when-downgrade, origin, origin-when-cross-origin, same-origin, strict-origin, strict-origin-when-cross-origin, unsafe-url
                body: JSON.stringify(data) // body data type must match "Content-Type" header
            });
            return response.json(); // parses JSON response into native JavaScript objects
        }
        const getAds = (data) => {
            postData('/api/v1/ad', data).then((response) => {
                let markers = response.data.map((ad) => {
                    let marker = new google.maps.Marker({
                        position: {
                            lat: ad.estate.lat,
                            lng: ad.estate.long,
                        },
                        icon: ad.is_dependable ? dependableIcon : undependableIcon,
                        map: map,
                        label: {
                            text: ad.price,
                            className: 'marker-label',
                        }
                    });
                    google.maps.event.addListener(marker, 'click', function() {
                        infowindow.setContent(infoWindowTemplate(ad));
                        infowindow.open(map, marker);
                    })
                    return marker;
                });
                markerCluster.clearMarkers();
                markerCluster.addMarkers(markers);
            });
        }
        const changeCenter = (lat, long) => {
            map.panTo({
                lat,
                lng: long
            })
        }
        const clusterIconRenderer = (cluster, stats) => {

            let position = cluster._position;
            let count = cluster.markers.length;

            return new google.maps.Marker({
                position,
                icon: {
                    url: `{{ asset('front-end/map-markers/cluster.svg') }}`,
                    scaledSize: new google.maps.Size(45, 45),
                },
                label: {
                    text: String(count),
                    color: "rgba(255,255,255,0.9)",
                    fontSize: "12px",
                },
                // adjust zIndex to be above other markers
                zIndex: 1000 + count,
            });
        }
        const onBoundsChangedHandler = () => {

            //use debounce;
            let center = map.getCenter().toJSON();
            let bounds = map.getBounds().toJSON();
            getAds({
                center: {
                    lat: center.lat,
                    long: center.lng,
                },
                second_point: {
                    lat: bounds.north,
                    long: bounds.east,
                }
            })

        }
        window.initAutocomplete = initAutocomplete;
    </script>
