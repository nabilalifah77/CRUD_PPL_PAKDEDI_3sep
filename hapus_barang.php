<?php
include "koneksi.php";

if (isset($_GET['id_barang'])) {
    $id = (int) $_GET['id_barang'];
    if ($koneksi->query("DELETE FROM barang WHERE id_barang = $id_barang")) {
        header("Location: index.php?msg=Barang berhasil dihapus&type=success");
    } else {
        header("Location: index.php?msg=Gagal menghapus barang: " . $koneksi->error . "&type=danger");
    }
    exit;
}
header("Location: index.php?msg=ID tidak ditemukan&type=danger");
exit;
?>
