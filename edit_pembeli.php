<?php
$koneksi = new mysqli("localhost", "root", "", "db_penjualan");

// Ambil data
$id = $_GET['id'];
$data = $koneksi->query("SELECT * FROM pembeli WHERE id_pembeli=$id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_pembeli = $_POST['nama_pembeli'];
    $kota = $_POST['kota'];
    $no = $_POST['no_hp'];

    $sql = "UPDATE pembeli SET nama_pembeli='$nama_pembeli', kota='$kota', no_hp='$no' WHERE id_pembeli=$id";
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
    <div class="card-header bg-warning text-white"><h4>Edit Pembeli</h4></div>
    <div class="card-body">
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Nama Pembeli</label>
          <input type="text" name="nama_pembeli" value="<?= $data['nama_pembeli'] ?>" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Kota</label>
          <input type="text" name="kota" value="<?= $data['kota'] ?>" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">No HP</label>
          <input type="number" name="no_hp" value="<?= $data['no_hp'] ?>" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>