(function($) {
  "use strict";

  $(document).ready(function($) {
    $('.google-map')
      .gmap3({
        center: [47.070713, 15.439504],
        zoom: 8,
        scrollwheel: false,
        mapTypeId: "defaultMap", // to select it directly
        mapTypeControlOptions: {
          mapTypeIds: [google.maps.MapTypeId.ROADMAP, "defaultMap"]
        }
      })
      .marker({
        position: [47.155662, 15.438819],
        icon: 'img/map-marker.png'
      })
      .styledmaptype(
        "defaultMap", [{
          "featureType": "administrative",
          "elementType": "labels.text.fill",
          "stylers": [{
            "color": "#333333"
          }]
        }, {
          "featureType": "landscape",
          "elementType": "all",
          "stylers": [{
            "color": "#f2f2f2"
          }]
        }, {
          "featureType": "poi",
          "elementType": "all",
          "stylers": [{
            "visibility": "off"
          }]
        }, {
          "featureType": "road",
          "elementType": "all",
          "stylers": [{
            "saturation": -100
          }, {
            "lightness": 120
          }]
        }, {
          "featureType": "road.highway",
          "elementType": "all",
          "stylers": [{
            "visibility": "simplified"
          }]
        }, {
          "featureType": "road.arterial",
          "elementType": "labels.icon",
          "stylers": [{
            "visibility": "off"
          }]
        }, {
          "featureType": "transit",
          "elementType": "all",
          "stylers": [{
            "visibility": "off"
          }]
        }, {
          "featureType": "water",
          "elementType": "all",
          "stylers": [{
            "color": "#B22D7E"
          }, {
            "visibility": "on"
          }]
        }], {
          name: "Default Map"
        }
      );

  });


}(jQuery));