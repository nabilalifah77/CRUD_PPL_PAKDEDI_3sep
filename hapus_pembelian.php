<?php
include "koneksi.php";

if (isset($_GET['id_pembelian'])) {
    $id = (int) $_GET['id'];
    $koneksi->query("DELETE FROM pembelian WHERE id_pembelian = $id_pembelian");
}

header("Location: index.php");
exit;
?>
