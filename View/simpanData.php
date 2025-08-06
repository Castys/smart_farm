<?php

include('../DataBase/Koneksi.php');

//get id
$kode = $_POST['kode'];
$name = $_POST['name'];
$satuan = $_POST['satuan'];
$harga = $_POST['harga'];
$image = $_POST['image'];

$simpan = mysqli_query($connection, "INSERT INTO produk VALUES ('$kode', '$name', '$satuan', '$harga', '$image')");
if($simpan) {
    header("location: Index.php");
} else {
    echo "DATA GAGAL DISIMPAN!";
}
?>