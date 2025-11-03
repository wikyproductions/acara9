<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kecamatan</title>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Lora:wght@700&family=Source+Sans+Pro&display=swap');

        body {
            font-family: 'Source Sans Pro', sans-serif;
            background-color: #fdfdfd;
            color: #222;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 0;
            padding: 40px;
            font-size: 16px;
        }
        h1 {
            font-family: 'Lora', serif;
            font-size: 2.5em;
            margin-bottom: 20px;
        }
        table {
            border-collapse: collapse;
            width: 90%;
            max-width: 1000px;
            margin: 30px 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 18px 25px;
            text-align: left;
        }
        th {
            font-weight: bold;
            color: #000;
            border-bottom: 2px solid #eee;
            text-transform: uppercase;
            font-size: 0.85em;
            letter-spacing: 0.5px;
        }
        tr {
            border-bottom: 1px solid #f5f5f5;
        }
        tr:last-child {
            border-bottom: none;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .button {
            display: inline-block;
            padding: 12px 25px;
            margin-bottom: 30px;
            background-color: #222;
            color: white;
            text-decoration: none;
            border-radius: 50px; /* pill shape */
            transition: all 0.3s ease;
            font-weight: bold;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .button:hover {
            background-color: #000;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>
    <h1>Data Kecamatan di Kabupaten Sleman</h1>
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

    echo "<a href='input/index.html' class='button'>+ Input Data Baru</a>";
        //output data of each row

        if ($result->num_rows > 0) {
            $locations = [];
            echo "<table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kecamatan</th>
                <th>Longitude</th>
                <th>Latitude</th>
                <th>Luas (Km²)</th>
                <th>Jumlah Penduduk</th>
                <th colspan='2' style='text-align: center;'>Aksi</th>
            </tr>
            </thead>
            <tbody>";

            // Menampilkan tiap baris data
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>" . $row["id"] . "</td>
                    <td>" . $row["kecamatan"] . "</td>
                    <td>" . $row["longitude"] . "</td>
                    <td>" . $row["latitude"] . "</td>
                    <td>" . $row["luas"] . "</td>
                    <td>" . $row["jumlah_penduduk"] . "</td>
                    <td><a href='hapus.php?id=" . $row["id"] . "'>Hapus</a></td>
                    <td><a href='edit.php?id=" . $row["id"] . "'>Edit</a></td>
                </tr>";
            }

            echo "</tbody></table>";
        } else {
            echo "<p>Tidak ada data untuk ditampilkan.</p>";
            $locations = []; // Initialize empty array if no results
        }
    
    //tutup koneksi
    $conn->close();
    
    ?>

</body>
</html>