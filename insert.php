<?php
include "connect.php";

if (isset($_POST['nama'])) {

    $id = $_POST['id_mahasiswa']; // 🔥 PENTING UNTUK EDIT

    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $gender = $_POST['gender'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $agama = $_POST['agama'];
    $prodi = $_POST['prodi'];
    $id_kelurahan =$_POST['id_kelurahan'];
    $tempat_tinggal = isset($_POST['tempat_tinggal']) 
    ? $_POST['tempat_tinggal'] 
    : "";

    $ukm = isset($_POST['ukm']) ? implode(", ", $_POST['ukm']) : "";

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

if (!empty($foto)) {
    move_uploaded_file($tmp, "upload/" . $foto);
} else {
    $foto = $_POST['foto_lama'];
}

    // 🔥 INI PENENTU UPDATE ATAU INSERT
    if (!empty($id)) {

        // UPDATE (EDIT DATA)
        $query = "UPDATE mahasiswa SET 
            nama='$nama',
            nim='$nim',
            agama='$agama',
            prodi='$prodi',
            jenis_kelamin='$gender',
            tanggal_lahir='$tanggal_lahir',
            ukm='$ukm',
            foto_profil='$foto',
            id_kelurahan='$id_kelurahan',
            tempat_tinggal='$tempat_tinggal'
        WHERE id_mahasiswa='$id'";

    } else {

        // INSERT (DATA BARU)
        $query = "INSERT INTO mahasiswa 
        (nama, nim, agama, prodi, jenis_kelamin, tanggal_lahir, ukm, foto_profil, id_kelurahan,tempat_tinggal)
        VALUES 
        ('$nama', '$nim', '$agama', '$prodi', '$gender', '$tanggal_lahir', '$ukm', '$foto', '$id_kelurahan','$tempat_tinggal')";
    }

    if ($conn->query($query) === TRUE) {
        echo "Berhasil simpan data";
    } else {
        echo "Gagal: " . $conn->error;
    }
}
?>