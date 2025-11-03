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

//mendapatkan data dari form
$id = $_POST['id'];
$kecamatan = $_POST['kecamatan'];
$longitude = $_POST['longitude'];
$latitude = $_POST['latitude'];
$luas = $_POST['luas'];
$jumlah_penduduk = $_POST['jumlah_penduduk'];

//query update data
$sql = "UPDATE data_kecamatan SET kecamatan='$kecamatan', longitude='$longitude', latitude='$latitude', luas='$luas', jumlah_penduduk='$jumlah_penduduk' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>