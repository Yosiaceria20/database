<?php

include "connect.php";

$id_kecamatan = $_POST['id_kecamatan'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM kelurahan
    WHERE id_kecamatan = '$id_kecamatan'"
);

echo '<option value="">
Pilih Kelurahan
</option>';

while($data = mysqli_fetch_assoc($query)){

    echo '<option value="' .
    $data['id_kelurahan'] .
    '">' .

    $data['nama_kelurahan'] .

    '</option>';
}
