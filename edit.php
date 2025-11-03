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

//mendapatkan id dari URL
$id = $_GET['id'];

//query ambil data
$sql = "SELECT * FROM data_kecamatan WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Kecamatan</title>
    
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
        form {
            background-color: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            width: 90%;
            max-width: 500px;
        }
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }
        input[type=text] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        input[type=submit] {
            background-color: #222;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        input[type=submit]:hover {
            background-color: #000;
        }
    </style>
</head>
<body>
    <h1>Edit Data Kecamatan</h1>
    <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <label for="kecamatan">Nama Kecamatan:</label>
        <input type="text" id="kecamatan" name="kecamatan" value="<?php echo $row['kecamatan']; ?>">
        <label for="longitude">Longitude:</label>
        <input type="text" id="longitude" name="longitude" value="<?php echo $row['longitude']; ?>">
        <label for="latitude">Latitude:</label>
        <input type="text" id="latitude" name="latitude" value="<?php echo $row['latitude']; ?>">
        <label for="luas">Luas (Km²):</label>
        <input type="text" id="luas" name="luas" value="<?php echo $row['luas']; ?>">
        <label for="jumlah_penduduk">Jumlah Penduduk:</label>
        <input type="text" id="jumlah_penduduk" name="jumlah_penduduk" value="<?php echo $row['jumlah_penduduk']; ?>">
        <input type="submit" value="Update">
    </form>
</body>
</html>

<?php
$conn->close();
?>