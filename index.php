<?php
include "connect.php";

$id = "";
$nama = "";
$nim = "";
$agama = "";
$jenis_kelamin = "";
$tanggal_lahir = "";
$prodi = "";
$ukm = [];
$foto_profil = "";
$id_kelurahan = "";
$id_kecamatan = "";
$id_kota = "";
$tempat_tinggal = "";

if(isset($_GET['id_mahasiswa'])){

    $id = $_GET['id_mahasiswa'];

    $query = "SELECT mahasiswa.*,kelurahan.id_kecamatan,kecamatan.id_kota
                FROM mahasiswa
                LEFT JOIN kelurahan
                ON mahasiswa.id_kelurahan = kelurahan.id_kelurahan

                LEFT JOIN kecamatan
                ON kelurahan.id_kecamatan = kecamatan.id_kecamatan 
                WHERE id_mahasiswa='$id'";

    $result = mysqli_query($conn, $query);

    $row = mysqli_fetch_assoc($result);

    $nama = $row['nama'];
    $nim = $row['nim'];
    $agama = $row['agama'];
    $jenis_kelamin = $row['jenis_kelamin'];
    $jenis_kelamin = $row['jenis_kelamin'];
    $tanggal_lahir = $row['tanggal_lahir'];
    $prodi= $row['prodi'];
    $ukm = explode(", ", $row['ukm']);
    $foto_profil = $row['foto_profil'];
    $id_kelurahan =$row['id_kelurahan'];
    $id_kecamatan =$row['id_kecamatan'];
    $id_kota =$row['id_kota'];
    $tempat_tinggal = $row['tempat_tinggal'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Mahasiswa</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Form Data Mahasiswa</h3>
        </div>

        <div class="card-body">
            <form method="POST" action="insert.php" enctype="multipart/form-data">
            <input type="hidden" name="id_mahasiswa" value="<?= $id ?>">


                <!-- Nama -->
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input name="nama" type="text" class="form-control" id="nama" placeholder="Masukkan nama" value="<?= $nama?>" required>
                
                </div>

                <!-- NIM -->
                <div class="mb-3">
                    <label for="nim" class="form-label">NIM</label>
                    <input name="nim" type="text" class="form-control" id="nim" placeholder="Masukkan NIM" value="<?= $nim?>" required>
                </div>

                <!-- Gender -->
                <div class="mb-3">
                    <label class="form-label d-block">Gender</label>
                    

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="laki" value="Laki-Laki" <?= ($jenis_kelamin == 'Laki-Laki') ? 'checked' : ''?>>
                        <label class="form-check-label" for="laki" >Laki-Laki</label>
                    </div>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="perempuan" value="Perempuan" <?= ($jenis_kelamin == 'Perempuan')? 'checked' : '' ?>>
                        <label class="form-check-label" for="perempuan" >Perempuan</label>
                    </div>
                </div>

                <!-- Tanggal Lahir -->
                <div class="mb-3">
                    <label for="tanggal_lahir" class="form-label">Tanggal lahir</label>
                    <input name="tanggal_lahir" type="date" class="form-control" id="tanggal_lahir" value="<?= $tanggal_lahir?>" required>
                </div>

                <!-- Agama -->
                <div class="mb-3">
                    <label for="agama" class="form-label">Agama</label>
                    <select class="form-select" id="agama" name ="agama">
                        <option selected disabled>Pilih Agama</option>
                        <option value="Islam" <?= ($agama == 'Islam') ? 'selected' : '' ?> >Islam</option>
                        <option value="Kristen" <?= ($agama == 'Kristen') ? 'selected' : '' ?>>Kristen</option>
                        <option value="Katolik" <?= ($agama == 'Katolik') ? 'selected' : '' ?>>Katolik</option>
                        <option value="Hindu" <?= ($agama == 'Hindu') ? 'selected' : '' ?>>Hindu</option>
                        <option value="Buddha" <?= ($agama == 'Buddha') ? 'selected' : '' ?>>Buddha</option>
                        <option value="Konghucu" <?= ($agama == 'Konghucu') ? 'selected' : '' ?>>Konghucu</option>
                    </select>
                </div>

                <!-- Program Studi -->
<div class="mb-3">
    <label for="prodi" class="form-label">Program Studi</label>
    <select class="form-select" id="prodi" name="prodi">

        <option disabled>Pilih Program Studi</option>

        <option value="Ilmu Komputer" <?= ($prodi == 'Ilmu Komputer') ? 'selected' : '' ?>>
            Ilmu Komputer
        </option>

        <option value="Sistem Informasi" <?= ($prodi == 'Sistem Informasi') ? 'selected' : '' ?>>
            Sistem Informasi
        </option>

        <option value="Matematika" <?= ($prodi == 'Matematika') ? 'selected' : '' ?>>
            Matematika
        </option>

        <option value="Sains Data" <?= ($prodi == 'Sains Data') ? 'selected' : '' ?>>
            Sains Data
        </option>

    </select>
</div>

                <!-- UKM -->
                <div class="mb-3">
                    <label class="form-label d-block">UKM</label>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="seni" name="ukm[]" value="Seni" <?= in_array('Seni', $ukm) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="seni">Seni</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="olahraga" name="ukm[]" value="Olahraga" <?= in_array('Olahraga', $ukm) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="olahraga">Olahraga</label>

                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="robotika" name="ukm[]" value="Robotika" <?= in_array('Robotika', $ukm) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="robotika">Robotika</label>

                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="pemrograman" name="ukm[]" value="Pemrograman" <?= in_array('Pemrograman', $ukm) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="pemrograman">Pemrograman</label>

                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="kerohanian" name="ukm[]" value="Kerohanian" <?= in_array('Kerohanian', $ukm) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="kerohanian">Kerohanian</label>

                    </div>
                </div>

                <!-- Pass Foto -->
                <div class="mb-3">
                    <label for="foto" class="form-label">Upload Pass Foto</label>
                    <?php if (!empty($foto_profil)) { ?>
                    <p>Foto Profil Saat Ini:</p>
                    <img src="upload/<?= $foto_profil ?>" width="100px" style="margin-bottom:10px;">
                    <?php } ?>
                    <input type="hidden" name="foto_lama" value="<?= $foto_profil ?>">
                    
                <input class="form-control" type="file" id="foto" name="foto">

                <!-- ALAMAT -->
                <div class="row mt-3">

                    <!-- Kota -->
                   <div class="col-md-4 mb-3">
                    <label class="form-label">
                        Kota
                    </label>

                    <select
                    class="form-select" id="kota">

                        <option value="">
                            Pilih Kota
                        </option>

                        <?php
                        $queryKota = mysqli_query(
                            $conn,
                            "SELECT * FROM kota"
                        );

                        while($kota =
                        mysqli_fetch_assoc($queryKota)){
                        ?>

                        <option
                        value="<?= $kota['id_kota'] ?>"

                        <?= ($id_kota ==
                        $kota['id_kota'])
                        ? 'selected' : '' ?>>

                            <?= $kota['nama_kota'] ?>

                        </option>

                        <?php } ?>

                    </select>
                    </div>


                    <!-- Kecamatan -->
                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Kecamatan
                        </label>

                        <select
                            class="form-select" id="kecamatan">

                                <option value="">
                                    Pilih Kecamatan
                                </option>

                                <?php
                                if(!empty($id_kota)){

                                    $queryKecamatan =
                                    mysqli_query(
                                        $conn,

                                        "SELECT * FROM kecamatan
                                        WHERE id_kota='$id_kota'"
                                    );

                                    while($kecamatan =
                                    mysqli_fetch_assoc(
                                    $queryKecamatan)){
                                ?>

                                <option
                                value="<?= $kecamatan['id_kecamatan'] ?>"

                                <?= ($id_kecamatan ==
                                $kecamatan['id_kecamatan'])
                                ? 'selected' : '' ?>>

                                    <?= $kecamatan['nama_kecamatan'] ?>

                                </option>

                                <?php
                                    }
                                }
                                ?>

                            </select>

                    </div>


                    <!-- Kelurahan -->
                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Kelurahan
                        </label>

                        <select
                            class="form-select" id="kelurahan" name="id_kelurahan">

                                <option value="">
                                    Pilih Kelurahan
                                </option>

                                <?php
                                if(!empty($id_kecamatan)){

                                    $queryKelurahan =
                                    mysqli_query(
                                        $conn,

                                        "SELECT * FROM kelurahan
                                        WHERE id_kecamatan='$id_kecamatan'"
                                    );

                                    while($kelurahan =
                                    mysqli_fetch_assoc(
                                    $queryKelurahan)){
                                ?>

                                <option
                                value="<?= $kelurahan['id_kelurahan'] ?>"

                                <?= ($id_kelurahan ==
                                $kelurahan['id_kelurahan'])
                                ? 'selected' : '' ?>>

                                    <?= $kelurahan['nama_kelurahan'] ?>

                                </option>

                                <?php
                                    }
                                }
                                ?>

                            </select>

                    </div>

                </div>

               <!-- Tempat tinggal -->
                
                        <div class="mb-3">
                            <label class="form-label d-block">Tempat Tinggal</label>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tempat_tinggal" value="Kos"
                                <?= ($tempat_tinggal == 'Kos') ? 'checked' : '' ?>>
                                <label class="form-check-label">Kos</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tempat_tinggal" value="Bersama orang tua"
                                <?= ($tempat_tinggal == 'Bersama orang tua') ? 'checked' : '' ?>>
                                <label class="form-check-label">Bersama orang tua</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tempat_tinggal" value="Bersama Kerabat"
                                <?= ($tempat_tinggal == 'Bersama Kerabat') ? 'checked' : '' ?>>
                                <label class="form-check-label">Bersama Kerabat</label>
                            </div>
                        </div>
                

                </div>

                <!-- Tombol -->
                <button type="submit" class="btn btn-success">
                    Simpan
                </button>

                <button type="reset" class="btn btn-secondary">
                    Reset
                </button>

            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- AJAX -->
<script>

$(document).ready(function(){

    // SAAT KOTA DIPILIH
    $('#kota').change(function(){

        var id_kota = $(this).val();

        $.ajax({

            url: "ambil_kecamatan.php",

            type: "POST",

            data: {
                id_kota: id_kota
            },

            success: function(data){

                $('#kecamatan').html(data);

                // reset kelurahan
                $('#kelurahan').html(
                    '<option value="">Pilih Kelurahan</option>'
                );

            }

        });

    });


    // SAAT KECAMATAN DIPILIH
    $('#kecamatan').change(function(){

        var id_kecamatan = $(this).val();

        $.ajax({

            url: "ambil_kelurahan.php",

            type: "POST",

            data: {
                id_kecamatan: id_kecamatan
            },

            success: function(data){

                $('#kelurahan').html(data);

            }

        });

    });

});

</script>

</body>
</html>