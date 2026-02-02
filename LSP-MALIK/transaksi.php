<?php
// Mengambil data perawatan dari index.php
// Jika tidak ada maka nilai default index 0
$id = $_GET['perawat'] ?? 0;

$perawatlist = [
    ["Perawatan 1", "Deskripsi Perawatan 1", 12500, "perawatan1.jpg"],
    ["Perawatan 2", "Deskripsi Perawatan 2", 13500, "perawatan2.jpg"],
    ["Perawatan 3", "Deskripsi Perawatan 3", 14500, "perawatan3.jpg"],
    ["Perawatan 4", "Deskripsi Perawatan 4", 15500, "perawatan4.jpg"],
];

// index perawatan dipilih
$pilper = $_POST['pilper'] ?? $id;

// mengambil harga dari array perawat
// index ke 2 menunjukan harga
$pilharga = $perawatlist[$pilper][2];

// Jumlah pembayaran
$jumlah = $_POST['jumlah'] ?? '';
$pembayaran = $_POST['pembayaran'] ?? '';

// Total harga
$hargatotal = $_POST['hargatotal'] ?? 0;
// Kembalian
$kembalian = 0;

// Ruang VIP
$ruang_vip = isset($_POST['ruang_vip']) ? 50000 : 0;

// Proses saat form di submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['hitungtotal'])) {
        $hargatotal = $pilharga * $jumlah;
    }

    if (isset($_POST['hitungkembalian'])) {
    if ($pembayaran < $hargatotal) {
        echo "<script>
        alert('Pembayaran kurang! Silakan masukkan nominal yang cukup.');
        </script>";
        $kembalian = 0;
    } else {
        $kembalian = $pembayaran - $hargatotal;
    }
    }

    if (isset($_POST['hitungtotal'])) {
        $hargatotal = ($pilharga * $jumlah) + $ruang_vip;
    }

    if (isset($_POST['simpan'])) {

    if ($pembayaran < $hargatotal) {
        echo "<script>
            alert('Gagal menyimpan! Pembayaran masih kurang.');
        </script>";
        return;
    }

    $notransaksi = $_POST['notransaksi'];
    $tanggal     = $_POST['tanggal'];
    $nama        = $_POST['nama'];
    $namaperawat = $perawatlist[$pilper][0];
    $jumlah      = $_POST['jumlah'];
    $ruangan     = isset($_POST['ruang_vip']) ? 'VIP (+50.000)' : 'Biasa';
    $kembalian   = $pembayaran - $hargatotal;

    echo "<script>
        alert(
            'DATA TRANSAKSI\\n\\n' +
            'No Transaksi : $notransaksi\\n' +
            'Tanggal      : $tanggal\\n' +
            'Nama         : $nama\\n' +
            'Perawatan    : $namaperawat\\n' +
            'Jumlah       : $jumlah\\n' +
            'Ruangan      : $ruangan\\n' +
            'Total Harga  : Rp $hargatotal\\n' +
            'Pembayaran   : Rp $pembayaran\\n' +
            'Kembalian    : Rp $kembalian'
        );
        window.location.href = 'index.php';
    </script>";
    }
}

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transaksi Perawatan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Perawatan</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="transaksi.php">Transaksi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">

        <div class="card">
            <div class="card-header">
                Detail Transaksi
            </div>

            <div class="card-body">

                <form method="post">

                    <!-- input no transaksi -->
                    <div class="mb-3">
                        <input type="number" class="form-control" name="notransaksi" placeholder="No Transaksi" required>
                    </div>

                    <!-- input tanggal -->
                    <div class="mb-3">
                        <input type="date" class="form-control" name="tanggal" required>
                    </div>

                    <!-- input nama pemesan -->
                    <div class="mb-3">
                        <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap" required>
                    </div>

                    <select class="form-select mb-3" name="pilper" onchange="this.form.submit()">
                        <?php foreach ($perawatlist as $index => $tampil) { ?>
                            <!-- value berisi index array (0,1,2,3) agar mudah mengambil harga & data lain -->
                            <option value="<?= $index ?>" <?= ($index == $pilper) ? 'selected' : '' ?>>
                                <?= $tampil[0] ?>
                            </option>
                        <?php } ?>
                    </select>

                    <!-- input harga perawatan -->
                    <div class="mb-3">
                        <input type="text" class="form-control" value="<?= $pilharga ?>" readonly>
                    </div>

                    <!-- input jumlah perawatan -->
                    <div class="mb-3">
                        <input type="number" class="form-control" name="jumlah" placeholder="Jumlah Perawatan"
                            value="<?= $jumlah ?>" required>
                    </div>

                    <!-- checkbox ruangan vip -->
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="ruang_vip" id="ruang_vip"
                            <?= isset($_POST['ruang_vip']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="ruang_vip">
                            Gunakan Ruang VIP (+ Rp 50.000)
                        </label>
                    </div>

                    <!-- tombol hitung total -->
                    <button class="btn btn-primary mb-3" name="hitungtotal">
                        Hitung Total
                    </button>

                    <!-- harga total otomatis terhitung -->
                    <div class="mb-3">
                        <input type="text" class="form-control" name="hargatotal" value="<?= $hargatotal ?>" readonly>
                    </div>

                    <!-- input pembayaran -->
                    <div class="mb-3">
                        <input type="number" class="form-control" name="pembayaran" placeholder="Pembayaran"
                            value="<?= $pembayaran ?>">
                    </div>

                    <!-- tombol hitung kembalian -->
                    <button class="btn btn-primary mb-3" name="hitungkembalian">
                        Hitung Kembalian
                    </button>

                    <!-- hitung kembalian otomatis -->
                    <div class="mb-3">
                        <input type="text" class="form-control" name="kembalian" value="<?= $kembalian ?>" readonly>
                    </div>

                    <!-- tombol simpan -->
                    <button type="submit" name="simpan" class="btn btn-primary">
                        Simpan
                    </button>

                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>