<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaflet js</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

	<style>
		html, body {
			height: 100%;
			margin: 0;
		}
		.leaflet-container {
			height: 100%;
			width: 100%;
			max-width: 100%;
			max-height: 100%;
		}
	</style>

</head>

<body>
    <div id="map"></div>

<script>
    <?php
    //koneksi ke database
    $servername="localhost";
    $username="root";
    $password="";
    $dbname="latihan_8";
    
    //membuat koneksi
    $conn=new mysqli($servername,$username,$password,$dbname);
    
    //cek koneksi
    if ($conn->connect_error){
        die("koneksi gagal" . $conn->connect_error);
    }
    $sql="SELECT*FROM data_kecamatan";
    $result = $conn->query($sql);
    $data = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    $conn->close();
    ?>

    const map = L.map('map').setView([<?php echo $data[0]['latitude']; ?>, <?php echo $data[0]['longitude']; ?>], 13);

	const tiles = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
		attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
		subdomains: 'abcd',
		maxZoom: 19
	}).addTo(map);

    <?php
    foreach ($data as $row) {
        echo "L.marker([" . $row['latitude'] . ", " . $row['longitude'] . "]).addTo(map)"
        . ".bindPopup('<b>" . $row['kecamatan'] . "</b>');\n";
    }
    ?>

</script>


</body>

</html>