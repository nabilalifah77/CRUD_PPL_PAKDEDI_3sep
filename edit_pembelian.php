<?php
$koneksi = new mysqli("localhost", "root", "", "db_penjualan");

// Ambil data
$id = $_GET['id'];
$data = $koneksi->query("SELECT * FROM pembelian WHERE id_pembelian=$id")->fetch_assoc();

// Ambil list pembeli & barang untuk dropdown
$pembeli = $koneksi->query("SELECT * FROM pembeli");
$barang  = $koneksi->query("SELECT * FROM barang");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_pembeli = $_POST['id_pembeli'];
    $id_barang  = $_POST['id_barang'];
    $jumlah     = $_POST['jumlah'];

    // hitung total harga
    $harga = $koneksi->query("SELECT harga FROM barang WHERE id_barang=$id_barang")->fetch_assoc()['harga'];
    $total_harga = $jumlah * $harga;

    $sql = "UPDATE pembelian SET id_pembeli='$id_pembeli', id_barang='$id_barang', jumlah='$jumlah', total_harga='$total_harga' WHERE id_pembelian=$id";
    if ($koneksi->query($sql)) {
        echo "<script>alert('Pembelian berhasil diupdate!'); window.location='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Pembelian</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
  <div class="card shadow">
    <div class="card-header bg-warning text-white"><h4>Edit Pembelian</h4></div>
    <div class="card-body">
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Pembeli</label>
          <select name="id_pembeli" class="form-control" required>
            <?php while ($row = $pembeli->fetch_assoc()) { ?>
              <option value="<?= $row['id_pembeli'] ?>" <?= $row['id_pembeli']==$data['id_pembeli'] ? 'selected' : '' ?>>
                <?= $row['nama_pembeli'] ?>
              </option>
            <?php } ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Barang</label>
          <select name="id_barang" class="form-control" required>
            <?php while ($row = $barang->fetch_assoc()) { ?>
              <option value="<?= $row['id_barang'] ?>" <?= $row['id_barang']==$data['id_barang'] ? 'selected' : '' ?>>
                <?= $row['nama_barang'] ?>
              </option>
            <?php } ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Jumlah</label>
          <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
