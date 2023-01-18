let map;
let service;
let infowindow;
let markers = [];
let center;
let currentType = "market";
const lat = parseFloat(document.querySelector("#lat").value);
const lng = parseFloat(document.querySelector("#long").value);
const nearbyButtons = document.querySelectorAll(".nearby-buttons");
function initMap() {
    center = new google.maps.LatLng(lat, lng);
    infowindow = new google.maps.InfoWindow();
    map = new google.maps.Map(document.getElementById("nearby-places"), {
        center: center,
        zoom: 15,
    });
    placeHomeMarker();
    service = new google.maps.places.PlacesService(map);
    filterPlaces("market", 0);
}

function filterPlaces(type, index) {
    currentType = type;
    var request = {
        location: center,
        radius: "1500",
        type: [type],
    };
    service.nearbySearch(request, callback);

    currentButton = nearbyButtons[index].parentElement;
    if (currentButton.classList.contains("active")) {
        currentButton.classList.remove("active");
        clearMarkers();
    } else currentButton.classList.add("active");

    function callback(results, status) {
        if (status == google.maps.places.PlacesServiceStatus.OK) {
            for (var i = 0; i < results.length; i++) {
                createMarker(results[i]);
            }
        }
    }
}

function clearMarkers() {
    for (let i = 0; i < markers.length; i++) {
        if (markers[i].type == currentType) {
            markers[i].setMap(null);
            markers.splice(i, 1);
        }
    }
    // markers = [];
}

function createMarker(place) {
    if (!place.geometry || !place.geometry.location) return;
    const marker = new google.maps.Marker({
        map,
        position: place.geometry.location,
        icon: icons[currentType],
    });
    marker.type = currentType;
    markers.push(marker);
    google.maps.event.addListener(marker, "click", () => {
        infowindow.setContent(place.name || "");
        infowindow.open(map, marker);
    });
}

function placeHomeMarker() {
    const marker = new google.maps.Marker({
        map,
        position: center,
        icon: icons["home"],
    });

    google.maps.event.addListener(marker, "click", () => {
        infowindow.setContent(
            `<div class="mapFilter"><div class="photo"><img src="{{ asset($ad->estate->media->first()->url) }}"></div><div class="words"><h2>فيلا للبيع حي النرجس</h2><h2 class="location">النرجس ، شمال ، الرياض</h2><h2 class="size">350 متر</h2><h2 class="time">تم إضافتها قبل 16 يوم</h2><h2 class="price">350 الف رس</h2></div></div><ul class="d-flex mapLinks"><li><a href="#">واتساب <img src="{{ asset('front-end/images/icons/whatsapp.svg') }}"/></a></li><li><a href="#">حجز موعد <i class="fa-solid fa-calendar-days"></i></a></li><li><a href="#">اتصل بنا <i class="fa-solid fa-phone-volume"></i></a></li></ul>`
        );
        infowindow.open(map, marker);
    });
}
