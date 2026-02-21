<?php
require_once("../config/koneksi.php");

// Fungsi ini digunakan untuk memperbarui data mahasiswa di database berdasarkan NIM yang dipilih. 
// Data yang bisa diubah meliputi nama, alamat, tanggal lahir, gender, dan usia.
function edit_data_mahasiswa($koneksi, $nim, $nama, $alamat, $tanggal_lahir, $gender, $usia) {

    $query = "UPDATE mahasiswa SET nama = '$nama', alamat = '$alamat', tanggal_lahir = '$tanggal_lahir', gender = '$gender', usia='$usia' WHERE nim = '$nim'";
    return mysqli_query($koneksi, $query);
}

// Fungsi ini digunakan untuk mengambil atau membaca data mahasiswa dari database berdasarkan NIM tertentu. 
// Biasanya dipakai untuk menampilkan data saat ingin mengedit mahasiswa.
function get_mahasiswa_by_nim($koneksi, $nim) {
    $query = "SELECT * FROM mahasiswa WHERE nim='$nim'";
    return mysqli_query($koneksi, $query);
}
$nim = $_GET['nim'] ?? null;
$data_lama = mysqli_fetch_assoc(get_mahasiswa_by_nim($koneksi, $nim));

$result = null;
$error  = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $gender = $_POST['gender'];
    $usia = $_POST['usia'];
    if ($nim && $nama && $alamat && $tanggal_lahir && $gender && $usia) {
        $result = edit_data_mahasiswa($koneksi, $nim, $nama, $alamat, $tanggal_lahir, $gender, $usia);
        if (!$result) {
            $error = mysqli_error($koneksi);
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
        <a href="../admin.php" class="btn btn-primary mb-3 text-black border-0" style="background-color: var(--warna2);">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
        <div class="card shadow card-transparent">
            <div class="card-header">
                <h2>Form Edit Kelas</h2>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" class="form-control" value="<?= $data_lama['nim'] ?>" readonly>
                        <input type="hidden" name="nim" value="<?= $data_lama['nim'] ?>">
                    </div>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" id="nama" class="form-control" name="nama" value="<?= $data_lama['nama'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <input type="text" id="alamat" class="form-control" name="alamat" value="<?= $data_lama['alamat'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" class="form-control" name="tanggal_lahir" value="<?= $data_lama['tanggal_lahir'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gender</label>
                        <select class="form-select" name="gender" value="<?= $data_lama['gender'] ?>" required>
                            <?php if($data_lama['gender'] == 'laki-laki'):?>
                            <option value="laki-laki" selected>Laki-laki</option>
                            <option value="perempuan">Perempuan</option>
                            <?php else:?>
                            <option value="laki-laki">Laki-laki</option>
                            <option value="perempuan" selected>Perempuan</option>
                            <?php endif ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="usia" class="form-label">Usia</label>
                        <input type="number" id="tanggal_lahir" class="form-control" name="usia" value="<?= $data_lama['usia'] ?>" required>
                    </div>
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <button type="reset" class="btn btn-secondary">Cancel</button>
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
