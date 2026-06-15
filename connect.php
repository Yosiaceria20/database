<?php
$conn = new mysqli ("localhost", "root", "", "db_data");

if ($conn->connect_error){
    die("Koneksi gagal: " . $conn->connect_error);

}

?>
