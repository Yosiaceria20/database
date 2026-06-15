<?php

include "connect.php";

$id_kota = $_POST['id_kota'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM kecamatan
    WHERE id_kota = '$id_kota'"
);

echo '<option value="">
Pilih Kecamatan
</option>';

while($data = mysqli_fetch_assoc($query)){

    echo '<option value="' .
    $data['id_kecamatan'] .
    '">' .

    $data['nama_kecamatan'] .

    '</option>';
}