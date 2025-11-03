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

//query hapus data
$sql = "DELETE FROM data_kecamatan WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>