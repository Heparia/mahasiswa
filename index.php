<?php 
require_once("config/koneksi.php");

$stat_gender = mysqli_query($koneksi, "SELECT gender, COUNT(*) as total FROM mahasiswa GROUP BY gender");
$stat_jumlah = mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM mahasiswa");

$rekap_gender = [];
while ($row = mysqli_fetch_assoc($stat_gender)) {
    $rekap_gender[$row['gender']] = $row['total'];
}

$jumlah = mysqli_fetch_assoc($stat_jumlah)['jumlah'];
$laki_laki = $rekap_gender['laki-laki'] ?? 0;
$perempuan = $rekap_gender['perempuan'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.3.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.datatables.net/responsive/3.0.2/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
    .deskripsi-singkat {
        max-width: 10px;
        white-space: nowrap;  
        overflow: hidden;      
        text-overflow: ellipsis; 
    }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top p-0">
        <div class="container-fluid p-3" style="background-color: var(--warna1);">
            <a class="navbar-brand text-white" href="#">Mahasiswa</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item text-white">
                        <a class="nav-link active text-white" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="admin.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main>
        <section class="container mt-3">
            <h1 class="text-center">Statistik</h1>
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0" style="background-color: var(--warna2);">
                        <div class="card-body text-center">
                            <h5 class="card-title">Jumlah Data Mahasiswa</h5>
                            <h2 class="text-black"><?= $jumlah ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0" style="background-color: var(--warna3);">
                        <div class="card-body text-center">
                            <h5 class="card-title">Mahasiswa Laki-laki</h5>
                            <h2 class="text-white"><?= $laki_laki ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0" style="background-color: var(--warna4);">
                        <div class="card-body text-center">
                            <h5 class="card-title">Mahasiswa Perempuan</h5>
                            <h2 class="text-white"><?= $perempuan ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <section>
        <div class="container mt-4">
            <div class="card card-shadow-sm">
                <div class="card-header" style="background-color: var(--warna1);">
                    <h1 class="text-white">Data Mahasiswa</h1>
                </div>
                <div class="card-body">
                    <table id="mahasiswa" class="table table-striped">
                        <thead>
                            <tr>
                                <th>NIM</th>
                                <th id="searchNama">Nama</th>
                                <th>Alamat</th>
                                <th>Tanggal Lahir</th>
                                <th>Gender</th>
                                <th>Usia</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $query = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nim DESC");

                            while ($data = mysqli_fetch_assoc($query)) {
                            ?>

                            <tr>
                                <td><?= $data['nim'] ?></td>
                                <td><?= $data['nama']; ?></td>
                                <td><?= $data['alamat']; ?></td>
                                <td><?= $data['tanggal_lahir']; ?></td>
                                <td><?= $data['gender']; ?></td>
                                <td><?= $data['usia']; ?></td>
                            </tr>

                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery dulu -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <!-- DataTables core -->
    <script src="https://cdn.datatables.net/2.3.7/js/dataTables.min.js"></script>

    <!-- Bootstrap adapter -->
    <script src="https://cdn.datatables.net/2.3.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.2/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.2/js/responsive.bootstrap5.min.js"></script>
    <script>
  
    // Kode tersebut berfungsi untuk menjalankan script setelah halaman selesai dimuat 
    // lalu menginisialisasi DataTable pada tabel dengan id `#mahasiswa` dengan fitur 
    // responsive, sorting default kolom pertama secara descending, pagination, pencarian, 
    // informasi jumlah data, pilihan jumlah baris per halaman, serta mengatur lebar 
    // kolom ke-2 menjadi 500px.
    $(document).ready(function() {
        const table_mahasiswa = new DataTable('#mahasiswa', {
            responsive:true,
            ordering: true,
            order: [[0, 'desc']],
            paging: true,
            searching: true,
            info: true,
            lengthMenu: [5,10,25,50],
            columnDefs: [
                { width: "500px", targets: 2 }
            ]
        });
        $(document)
    });
    
    </script>

</body>
</html>