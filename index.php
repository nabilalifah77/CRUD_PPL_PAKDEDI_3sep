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
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

    <h2 class="text-center mb-4"> DASHBOARD PENJUALAN</h2>
    <!-- SEARCH -->
    <form method="get" class="d-flex mb-3">
        <input type="text" name="search" class="form-control me-2" placeholder="cari data" value="<?= $search ?>">
        <button type="submit" class="btn btn-success">Search</button>
    </form>


<div class="container mt-4">
  <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-<?php echo $_GET['type'] === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
      <?php echo htmlspecialchars($_GET['msg']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>


  <!-- TABLE BARANG -->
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
        <th>Aksi</th>
      </tr>
      <?php
      $barang = $koneksi->query("SELECT * FROM barang WHERE nama_barang LIKE '%$search%'");
      while ($row = $barang->fetch_assoc()) {
        echo "<tr>
          <td>{$row['id_barang']}</td>
          <td>{$row['nama_barang']}</td>
          <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
          <td>{$row['stok']}</td>
          <td>
              <a href='edit_barang.php?id={$row['id_barang']}' class='btn btn-warning btn-sm'>Edit</a>
              <a href='hapus_barang.php?id={$row['id_barang']}' 
                 onclick=\"return confirm('Yakin ingin menghapus data ini?');\" 
                 class='btn btn-danger btn-sm'>Hapus</a>
              <a href='tambah_stok.php?id={$row['id_barang']}' class='btn btn-success btn-sm'>Tambah Stok</a>
          </td>
        </tr>";
      }
      ?>
    </table>
  </div>
</div>


    <!-- TABEL PEMBELI -->
    <div class="card">
  <div class="card-header">
    <b>Tabel Pembeli</b>
    <a href="tambah_pembeli.php" class="btn btn-primary btn-sm float-end">Tambah Pembeli</a>
  </div>
  <div class="card-body">
      <table class="table table-bordered">
            <tr class="table-dark">
          <th>ID Pembeli</th>
          <th>Nama Pembeli</th>
          <th>Kota</th>
          <th>No HP</th>
          <th>Aksi</th>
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
           <td>
              <a href='edit_pembeli.php?id={$row['id_pembeli']}' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='hapus_pembeli.php?id={$row['id_pembeli']}' 
                           onclick=\"return confirm('Yakin ingin menghapus data ini?');\" 
                           class='btn btn-danger btn-sm'>Hapus</a>
           </td>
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
        <th>ID Barang</th>
        <th>Pembeli</th>
        <th>Barang</th>
        <th>Jumlah</th>
        <th>Total Harga</th>
        <th>Tanggal</th>
        <th>Aksi</th>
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
         <td>
              <a href='edit_pembelian.php?id={$row['id_pembelian']}' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='hapus_pembelian.php?id={$row['id_pembelian']}' 
                           onclick=\"return confirm('Yakin ingin menghapus data ini?');\" 
                           class='btn btn-danger btn-sm'>Hapus</a>
           </td>
           </tr>"; 
      }
      ?>
      </table>
  </div>
</div>
</body>
</html>