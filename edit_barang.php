<?php
$koneksi = new mysqli("localhost", "root", "", "db_penjualan");

// Ambil data
$id = $_GET['id'];
$data = $koneksi->query("SELECT * FROM barang WHERE id_barang=$id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $sql = "UPDATE barang SET nama_barang='$nama', harga='$harga', stok='$stok' WHERE id_barang=$id";
    if ($koneksi->query($sql)) {
        echo "<script>alert('Barang berhasil diupdate!'); window.location='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
  <div class="card shadow">
    <div class="card-header bg-warning text-white"><h4>Edit Barang</h4></div>
    <div class="card-body">
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Nama Barang</label>
          <input type="text" name="nama_barang" value="<?= $data['nama_barang'] ?>" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Harga</label>
          <input type="number" name="harga" value="<?= $data['harga'] ?>" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Stok</label>
          <input type="number" name="stok" value="<?= $data['stok'] ?>" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>