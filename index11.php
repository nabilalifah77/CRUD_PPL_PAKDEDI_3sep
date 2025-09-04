<?php
$koneksi = new mysqli("localhost", "root", "", "db_penjualan");

$search = isset($_GET['search']) ? $_GET['search'] : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INDEX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
</head>
<body class="bg-light p-4">
    <h2 class="text-center mb-4"> DASHBOARD PENJUALAN</h2>
    <!-- SEARCH -->
    <form method="get" class="d-flex mb-3">
        <input type="text" name="search" class="form-control me-2" placeholder="cari data" value="<?= $search ?>">
        <button type="submit" class="btn btn-success">Search</button>
    </form>

    <!-- TABEL BARANG -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <b>Tabel Barang</b>
        <a href="tambah_barang.php" class="btn btn-primary btn-sm">Tambah Barang</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr class="table-dark">
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
            <?php
            $barang = $koneksi->query("SELECT * FROM barang WHERE nama_barang LIKE '%$search%'");
            while ($row = $barang->fetch_assoc()) {
                echo "<tr>
                <td>{$row['id_barang']}</td>
                <td>{$row['nama_barang']}</td>
                <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                <td>{$row['stok']}</td>
                </tr>";
            }
            ?>
        </table>
    </div>

    <!-- TABEL PEMBELI -->
    <div class="card">
  <div class="card-header">
    <b>Tabel Pembeli</b>
    <a href="tambah_pembeli.php" class="btn btn-primary btn-sm float-end">Tambah Pembeli</a>
  </div>
  <div class="card-body">
    <table class="table table-bordered table-striped">
        <tr>
          <th>ID Pembeli</th>
          <th>Nama Pembeli</th>
          <th>Kota</th>
          <th>No HP</th>
        </tr>
      <body>
        <?php
        $pembeli = $koneksi->query("SELECT * FROM pembeli WHERE nama_pembeli LIKE '%$search%'");
        $query = mysqli_query($koneksi, "SELECT * FROM pembeli");
        while($row = mysqli_fetch_assoc($query)){
          echo "<tr>;
           <td>{$row['id_pembeli']}</td>
           <td>{$row['nama_pembeli']}</td>
           <td>{$row['kota']}</td>
           <td>{$row['no_hp']}</td>
           </tr>";
        }
        ?>
      </body>
    </table>
  </div>
</div>


<!-- TABLE PEMBELIAN -->
<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <b>Tabel Pembelian (Transaksi)</b>
    <a href="tambah_pembelian.php" class="btn btn-primary btn-sm"> Tambah Transaksi</a>
  </div>
  <div class="card-body">
    <table class="table table-bordered">
      <tr class="table-dark">
        <th>ID</th>
        <th>Pembeli</th>
        <th>Barang</th>
        <th>Jumlah</th>
        <th>Total Harga</th>
        <th>Tanggal</th>
      </tr>
      <?php
       $pembelian = $koneksi->query("
        SELECT pembelian.id_pembelian, pembeli.nama_pembeli, barang.nama_barang, pembelian.jumlah, pembelian.total_harga, pembelian.tanggal
        FROM pembelian 
        JOIN pembeli ON pembelian.id_pembeli = pembeli.id_pembeli
        JOIN barang  ON pembelian.id_barang = barang.id_barang
        WHERE pembeli.nama_pembeli LIKE '%$search%' OR barang.nama_barang LIKE '%$search%'
        ORDER BY pembelian.tanggal DESC
      ");
      while ($row = $pembelian->fetch_assoc()) {
        echo "<tr>
          <td>{$row['id_pembelian']}</td>
          <td>{$row['nama_pembeli']}</td>
          <td>{$row['nama_barang']}</td>
          <td>{$row['jumlah']}</td>
          <td>Rp " . number_format($row['total_harga'], 0, ',', '.') . "</td>
          <td>{$row['tanggal']}</td>
        </tr>";  
      }
      ?>
      </table>
  </div>
</div>
</body>
</html>