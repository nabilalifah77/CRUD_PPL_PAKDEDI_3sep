<?php
// Koneksi
$koneksi = new mysqli("localhost", "root", "", "db_penjualan");

// Ambil data pembeli & barang untuk dropdown
$pembeli = $koneksi->query("SELECT * FROM pembeli");
$barang = $koneksi->query("SELECT * FROM barang");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_pembeli = $_POST['id_pembeli'];
    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah'];

    // Ambil harga barang
    $h = $koneksi->query("SELECT harga FROM barang WHERE id_barang=$id_barang")->fetch_assoc();
    $total = $h['harga'] * $jumlah;

    $sql = "INSERT INTO pembelian (id_pembeli, id_barang, jumlah, total_harga) 
            VALUES ('$id_pembeli', '$id_barang', '$jumlah', '$total')";
    if ($koneksi->query($sql)) {
        echo "<script>alert('Pembelian berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $koneksi->error . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INDEX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    background: linear-gradient(135deg, #fdfcfb 0%, #f3e5d7 50%, #8d6e63 100%);
    color: #4e342e; /* deep brown text */
    min-height: 100vh;
  }
  .navbar {
    background-color: #8d6e63 !important; /* brown pastel */
  }
  .navbar-brand, .nav-link {
    color: #fff !important;
  }
  .card {
    background: #fff;
    border: none;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    border-radius: 12px;
  }
  .card-header {
    background-color: #a1887f !important; /* soft brown */
    color: #fff;
    font-weight: bold;
  }
  .btn-primary {
    background-color: #a1887f;
    border-color: #a1887f;
  }
  .btn-success {
    background-color: #6d4c41;
    border-color: #6d4c41;
  }
  .btn-warning {
    background-color: #d7ccc8;
    border-color: #d7ccc8;
    color: #4e342e;
  }
  .btn-danger {
    background-color: #8d6e63;
    border-color: #8d6e63;
  }
  .table-dark {
    background-color: #8d6e63 !important;
  }
</style>

<style>
  body {
    background-color: #f3e5d7; /* cream pastel */
    color: #4e342e; /* deep brown text */
  }
  .navbar {
    background-color: #8d6e63 !important; /* brown pastel */
  }
  .navbar-brand, .nav-link {
    color: #fff !important;
  }
  .card-header {
    background-color: #a1887f !important; /* soft brown */
    color: #fff;
  }
  .btn-primary {
    background-color: #a1887f;
    border-color: #a1887f;
  }
  .btn-success {
    background-color: #6d4c41;
    border-color: #6d4c41;
  }
  .btn-warning {
    background-color: #d7ccc8;
    border-color: #d7ccc8;
    color: #4e342e;
  }
  .btn-danger {
    background-color: #8d6e63;
    border-color: #8d6e63;
  }
  .table-dark {
    background-color: #8d6e63 !important;
  }
</style>

<body class="bg-light p-4">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary rounded-3 mb-4 shadow">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">Penjualan</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
        data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" 
        aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="tambah_barang.php">Barang</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="tambah_pembeli.php">Pembeli</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="tambah_pembelian.php">Pembelian</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">Tambah Pembelian</h4>
    </div>
    <div class="card-body">
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Pilih Pembeli</label>
          <select name="id_pembeli" class="form-control" required>
            <option value="">-- Pilih --</option>
            <?php while($p = $pembeli->fetch_assoc()) { ?>
              <option value="<?= $p['id_pembeli'] ?>"><?= $p['nama_pembeli'] ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Pilih Barang</label>
          <select name="id_barang" class="form-control" required>
            <option value="">-- Pilih --</option>
            <?php while($b = $barang->fetch_assoc()) { ?>
              <option value="<?= $b['id_barang'] ?>"><?= $b['nama_barang'] ?> (Stok: <?= $b['stok'] ?>)</option>
            <?php } ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Jumlah</label>
          <input type="number" name="jumlah" class="form-control" required min="1">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>