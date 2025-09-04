<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data barang
    $result = $koneksi->query("SELECT * FROM barang WHERE id_barang = $id");
    $barang = $result->fetch_assoc();

    if (!$barang) {
        die("Barang tidak ditemukan!");
    }
}

if (isset($_POST['tambah'])) {
    $id = $_POST['id_barang'];
    $stok_tambah = $_POST['stok_tambah'];

    // Update stok
    $koneksi->query("UPDATE barang SET stok = stok + $stok_tambah WHERE id_barang = $id");

    echo "<script>alert('Stok berhasil ditambahkan!'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4>Tambah Stok Barang</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="id_barang" value="<?php echo $barang['id_barang']; ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" class="form-control" value="<?php echo $barang['nama_barang']; ?>" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok Saat Ini</label>
                    <input type="text" class="form-control" value="<?php echo $barang['stok']; ?>" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tambah Stok</label>
                    <input type="number" name="stok_tambah" class="form-control" required>
                </div>

                <button type="submit" name="tambah" class="btn btn-success">Tambah</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
