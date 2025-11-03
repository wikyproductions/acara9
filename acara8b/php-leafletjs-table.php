<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WEB GIS Kabupaten Sleman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="apple-touch-icon" sizes="180x180" href="ugm_ico/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="ugm_ico/favicon-32x32.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="manifest" href="ugm_ico/site.webmanifest">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }
        #main-container {
            flex: 1;
            display: flex;
            overflow: hidden;
        }
        #table-container {
            width: 50%;
            overflow-y: auto;
            padding: 20px;
        }
        #map-container {
            width: 50%;
        }
        #map {
            height: 100%;
            width: 100%;
        }
        .bg-custom-gradient {
            background: radial-gradient(circle, #000000ff, #a4a4a4ff);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-custom-gradient">
    <div class="container-fluid">
        <div class="w-100 d-flex justify-content-center align-items-center">
            <span class="navbar-brand mb-0 text-center" style="font-size: 1.8rem; line-height: 1.2;">
                <i class="bi bi-map" style="color: black;"></i> WEB GIS Data Penduduk<br>Kabupaten Sleman
            </span>
        </div>
    </div>
</nav>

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
    ?>

    <div id="main-container">
        <div id="table-container">
            <h2>Data Kecamatan</h2>
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        
                        <th>Nama Kecamatan</th>
                        <th>Longitude</th>
                        <th>Latitude</th>
                        <th>Luas (Km²)</th>
                        <th>Jumlah Penduduk</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($data)) {
                        foreach ($data as $row) {
                            echo "<tr>
                                
                                <td>" . $row["kecamatan"] . "</td>
                                <td>" . $row["longitude"] . "</td>
                                <td>" . $row["latitude"] . "</td>
                                <td>" . $row["luas"] . "</td>
                                <td>" . $row["jumlah_penduduk"] . "</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>Tidak ada data</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <div id="map-container">
            <div id="map"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const map = L.map('map').setView([<?php echo !empty($data) ? $data[0]['latitude'] : 0; ?>, <?php echo !empty($data) ? $data[0]['longitude'] : 0; ?>], 11);

        const tiles = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a>Dwiky</a>',
            subdomains: 'abcd',
            maxZoom: 19
        }).addTo(map);

        var blackIcon = L.icon({
            iconUrl: 'https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-black.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
            shadowSize: [41, 41]
        });

        <?php
        if (!empty($data)) {
            foreach ($data as $row) {
                echo "L.marker([" . $row['latitude'] . ", " . $row['longitude'] . "], {icon: blackIcon}).addTo(map)"
                . ".bindPopup('<b>" . $row['kecamatan'] . "</b>');\n";
            }
        }
        $conn->close();
        ?>
    </script>

</body>
</html>
