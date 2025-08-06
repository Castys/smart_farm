<?php

//deklasrasi variabel
$host = "localhost";
$username = "root";
$password = "";
$database = "smart_farm";    

$connection = mysqli_connect($host, $username, $password, $database);

if($connection) {
    // echo "Koneksi Berhasil!";
} else {
    // echo "Koneksi Gagal! : ". mysqli_connect_error();
}

?>