<?php
include "koneksi.php";

if (isset($_GET['id_pembeli'])) {
    $id = (int) $_GET['id_pembeli'];

    // cek apakah ID ada di database
    $cek = $koneksi->query("SELECT * FROM pembeli WHERE id_pembeli = $id");
    if ($cek->num_rows == 0) {
        die("❌ Data pembeli dengan ID $id tidak ditemukan!");
    }

    // coba hapus
    $sql = "DELETE FROM pembeli WHERE id_pembeli = $id";
    if ($koneksi->query($sql)) {
        echo "✅ Data pembeli dengan ID $id berhasil dihapus.<br>";
        echo "<a href='index.php'>Kembali ke Index</a>";
    } else {
        die("❌ Gagal menghapus data: " . $koneksi->error);
    }
} else {
    die("❌ Parameter ID tidak ditemukan.");
}
?>
