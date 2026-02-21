<?php
require_once("../config/koneksi.php");

// Fungsi tersebut digunakan untuk menangkap error saat proses
// memasukkan data ke database agar program tidak langsung berhenti jika terjadi kesalahan. 
// Jika data berhasil disimpan, fungsi akan mengembalikan nilai `true`. 
// Jika terjadi error seperti NIM duplikat, program akan menangkap dan mengembalikan pesan kesalahan.

function tambah_mahasiswa(
    $koneksi,
    $nim,
    $nama, 
    $alamat,
    $tanggal_lahir,
    $gender,
    $usia
) {

    try {

        $query = "INSERT INTO mahasiswa (nim, nama, alamat, tanggal_lahir, gender, usia) 
                  VALUES ('$nim', '$nama', '$alamat', '$tanggal_lahir', '$gender', '$usia')";

        mysqli_query($koneksi, $query);

        return true;

    } catch (mysqli_sql_exception $e) {

        return $e->getMessage();
    }
}

$result = null;
$error  = null;

// Jalankan hanya jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $gender = $_POST['gender'];
    $usia = $_POST['usia'];
    if ($nim && $nama && $alamat && $tanggal_lahir && $gender && $usia) {
        
        $result = tambah_mahasiswa($koneksi, $nim, $nama, $alamat, $tanggal_lahir, $gender, $usia);
        if ($result !== true) {
            $error = $result;
            $result = false;
        }
    } else {
        $result = false;
        $error  = "Input tidak lengkap";
    }
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pembelian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="bg-gradient-purple-blue">
    <div class="container mt-3">
        <a href="../admin.php" class="btn btn-primary mb-3 border-0 text-black" style="background-color: var(--warna2);">
            <i class="bi bi-arrow-left" style="background-color: var(--warna2);"></i>
            Kembali
        </a>
        <div class="card shadow card-transparent">
            <div class="card-header">
                <h2>Form Tambah Mahasiswa</h2>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" id="nim" class="form-control" name="nim" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" id="nama" class="form-control" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <input type="text" id="alamat" class="form-control" name="alamat" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" class="form-control" name="tanggal_lahir" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gender</label>
                        <select class="form-select" name="gender" required>
                            <option value="laki-laki" selected>Laki-laki</option>
                            <option value="perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="usia" class="form-label">Usia</label>
                        <input type="number" id="tanggal_lahir" class="form-control" name="usia" required>
                    </div>
                    <button type="submit" class="btn btn-success">Submit</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                </form>
            </div>
        </div>
    </div>

<?php if ($result !== null): ?>

    <script>

    <?php if ($result): ?>

        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data mahasiswa berhasil disimpan!',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = "../admin.php";
        });

    <?php else: ?>

        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: <?php echo json_encode($error); ?>,
            confirmButtonText: 'Kembali'
        });

    <?php endif; ?>

    </script>

<?php endif; ?>

</body>
</html>
