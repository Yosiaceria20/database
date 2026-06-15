<?php
include "connect.php";

if(isset($_GET['id_mahasiswa'])){

    $id = $_GET['id_mahasiswa'];

    $query = "DELETE FROM mahasiswa
              WHERE id_mahasiswa='$id'";

    if($conn->query($query) === TRUE){

        header("Location: daftar-mahasiswa.php");
        exit();

    } else {

        echo "Gagal menghapus data";
    }
}
?>