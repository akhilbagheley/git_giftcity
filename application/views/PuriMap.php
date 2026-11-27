<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Puri Map</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <!-- KML plugin -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-plugins/3.0.0/layer/vector/KML.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    #map { width: 100%; height: 100vh; }
   #googleMap { width: 100%; height: 100vh; }
  #layerToggleBtn {
  position: absolute;
  top: 60px;   /* push it below + / - buttons */
  left: 10px;  /* keep on left */
  z-index: 1000;
  background: white;
  padding: 6px 12px;
  border: 1px solid #ccc;
  border-radius: 4px;
  cursor: pointer;
  font-size: 14px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}
.leaflet-popup-content b>img {
    max-width: 100%;
    width: 100%;
    object-fit: scale-down;
    object-position: 50% 50%;
}
</style>
</head>
<body>
  <!-- <label for="cars">Site Status:</label>
  <select name="site_status" id="site_status">
    <option value="0">Surveyed</option>
    <option value="1">Completed</option>
    <option value="All">All</option>
    <option value="2">Opel</option>
    <option value="3">Audi</option>
  </select> -->
  <div id="googleMap"></div>
 <script>
   var lat_long2 = '<?=$allLocations?>';
  var markers = JSON.parse(lat_long2);
  
    var zoomin = 14;
    var state_center = {
      lat: 19.8135,
      lng: 85.8312
    };
    var baseUrl = 'https://simhasthpmis.in/';

    function myMap(kmlUrls = []) {

      // var site_status = $('#site_status').val();
      if (kmlUrls.length == 0) {
        var mplocation = {
          location_data: 'Madhya_Pradesh.kml'
        };
        var ujjainlocation = {
          location_data: 'Ujjain2.kml'
        };
        kmlUrls.push(mplocation);
        kmlUrls.push(ujjainlocation);
      }


      const map = new google.maps.Map(document.getElementById("googleMap"), {
        zoom: parseInt(zoomin),
        center: state_center,
        mapTypeId: 'satellite',
        zoomControl: true,
        styles: [{
          "featureType": "road",
          "stylers": [{
            "visibility": "off"
          }]
        }]
      });

      if(markers.length > 0){
        const infoWindow = new google.maps.InfoWindow();
        console.log(markers,' check all data here for markers')
        $.each(markers, function(i, v) {

          // if(v.site_status==site_status || site_status=='All'){
            var icon_image = "http://maps.google.com/mapfiles/ms/icons/blue-dot.png";
            if(v.site_status==1){
              icon_image = "http://maps.google.com/mapfiles/ms/icons/green-dot.png";
            }
            // if(site_status==1){
            //   icon_image = "http://maps.google.com/mapfiles/ms/icons/green-dot.png";
            // }

            var lat = parseFloat(v.latitude);
            var lng = parseFloat(v.longitude);
            if (lat && lng) {
              var marker =  new google.maps.Marker({
                position: {
                  lat: parseFloat(lat),
                  lng: parseFloat(lng)
                },
                map,
                title: v.address_location,
                icon: icon_image,
              });
              var img_url = '<?=base_url("uploads/puri/Images/")?>'+v.image_name
              marker.addListener("click", function () {
                infoWindow.setContent(`<b ><img src='${img_url}' height='500' width='500' /></b><br/><p>${v.image_name}</p><br/>${v.address_location || ""}`);
                infoWindow.open(map, marker);
              });
              marker.addListener("mouseover", function () {
                infoWindow.setContent(v.address_location || "");
                infoWindow.open(map, marker);
              });

              marker.addListener("mouseout", function () {
                // infoWindow.close();
              });
            }
  // }


        });
      }

      // Add KML layers
      if (kmlUrls.length > 0) {
        var i=1;
        kmlUrls.forEach(function(urls,index) {
          if(i< 26){
            console.log(baseUrl + 'uploads/location_document/' + urls.location_data, ' location')
            var kmlLayer = new google.maps.KmlLayer({
              url: baseUrl + 'uploads/location_document/' + urls.location_data,
              suppressInfoWindows: true,
              preserveViewport: true,
              map: map
            });
            kmlLayer.addListener('status_changed', function() {
              const status = kmlLayer.getStatus();
              console.log('KML Status Code:', status);
            });
            
          };
           i++;
        });
      }
    }
</script>
<script>
  $(document).on('change','#site_status',function(){
    myMap(kmlUrls = [])
  })
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDK-6q96DCyyr5qidA5Dih_Pv_y0yucE9Y&callback=myMap" async defer></script>

</body>
</html>
