<?php 
require_once("config/koneksi.php");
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
    <nav class="navbar navbar-expand-lg bg-body-tertiary p-0">
        <div class="container-fluid p-3" style="background-color: var(--warna1);">
            <a class="navbar-brand text-white" href="#">Mahasiswa</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active text-white" aria-current="page" href="admin.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <div class="card card-shadow-sm">
            <div class="card-header d-flex flex-row justify-content-between align-items-center text-white" style="background-color: var(--warna1);">
                <h1>Data Mahasiswa</h1>
                <a href="proses/tambah.php" class="btn btn-primary">
                    + Tambah Mahasiswa
                </a>
            </div>
            <div class="card-body">
                <table id="kelas" class="table table-striped">
                    <thead>
                        <tr>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Tanggal Lahir</th>
                            <th>Gender</th>
                            <th>Usia</th>
                            <th>Aksi</th>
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
                            <td>
                                <a href="proses/edit.php?nim=<?php echo $data['nim']?>" class="btn btn-warning">Edit</a>
                                <a href="proses/delete.php?nim=<?php echo $data['nim']; ?>"class="btn btn-danger btn-hapus" data-id="<?= $data['id'] ?>">Hapus</a>
                            </td>
                        </tr>

                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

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
        $('#kelas').DataTable({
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
        // Kode tersebut berfungsi untuk menangkap klik pada tombol dengan class `.btn-hapus`, 
        // menghentikan aksi default link, mengambil `id` dan `url` dari elemen yang diklik, 
        // lalu menampilkan konfirmasi SweetAlert, dan jika pengguna menekan “Ya, hapus!” 
        // maka browser akan diarahkan ke URL tersebut untuk menjalankan proses penghapusan.
        $(document).on('click', '.btn-hapus', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            Swal.fire({
                title: 'Yakin hapus data ini?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        });
        $(document)
    });
    </script>

</body>
</html>