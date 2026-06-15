<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Mahasiswa</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

    <style>
        table{
            border-collapse: collapse;
            width: 100%;
        }

        th, td{
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th{
            background-color: blueviolet;
        }

        tr:nth-child(even){
            background-color: #f2f2f2;
        }

        
        .btn-danger{
    background-color: red !important;
    color:white
}

.btn-warning{
    background-color: yellowgreen !important;
    
}
    </style>
</head>

<tbody>
    <table>
         <tr>
        <th>Nama</th>
        <th>NIM</th>
        <th>Agama</th>
        <th>UKM</th>
        <th>JK</th>
        <th>Tanggal Lahir</th>
        <th>Program Studi</th>
        <th>Alamat</th>
        <th>Tempat Tinggal</th>
        <th>Foto</th>
        <th>Aksi</th>
        
        
       
    </tr>
        <?php
    
        include "connect.php";
       $query = "SELECT mahasiswa.*, kota.nama_kota, kecamatan.nama_kecamatan, kelurahan.nama_kelurahan FROM mahasiswa 
                LEFT JOIN kelurahan ON mahasiswa.id_kelurahan = kelurahan.id_kelurahan 
                LEFT JOIN kecamatan ON kelurahan.id_kecamatan = kecamatan.id_kecamatan
                LEFT JOIN kota ON kecamatan.id_kota = kota.id_kota

        ";
            $result = $conn->query($query);
            if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()){
         ?>
         <tr>
            <td><?= $row ['nama'];?> </td>
            <td><?= $row ['nim'];?>  </td>
            <td><?= $row ['agama'];?> </td>
            <td><?= $row ['ukm']?>   </td>
            <td><?= $row ['jenis_kelamin']?>  </td>
            <td><?= $row ['tanggal_lahir']?> </td>
            <td><?= $row ['prodi']?> </td>
            <td>
                <?= $row['nama_kelurahan'] ?>,
                <?= $row['nama_kecamatan'] ?>,
                <?= $row['nama_kota'] ?>
            </td>
            <td><?= $row ['tempat_tinggal']?> </td>
            <td> <img src="upload/<?= $row['foto_profil'] ?>" width="50px" /> </td>

            <td>
            <div style="display: flex; gap: 10px; justify-content: center;">

                <a href="index.php?id_mahasiswa=<?= $row['id_mahasiswa'];?>">
                    <button class="btn btn-warning">
                        Edit
                    </button>
                </a>

                <a href="hapus.php?id_mahasiswa=<?= $row['id_mahasiswa']?>"
                onclick="return confirm('Yakin ingin menghapus data ini?')">

                    <button class="btn btn-danger">
                        Hapus
                    </button>

                </a>

            </div>
        </td>
            
       
         </tr>

        <?php

            }


            }

        ?>
    </table>
    
</tbody>
</html>