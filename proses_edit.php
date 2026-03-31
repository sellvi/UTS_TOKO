<?php
include 'koneksi.php';

$id = $_POST['id_produk'];
$nama = $_POST['nama_produk'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];
$deskripsi = $_POST['deskripsi'];

mysqli_query($conn, "UPDATE produk SET
    nama_produk='$nama',
    harga='$harga',
    stok='$stok',
    deskripsi='$deskripsi'
    WHERE id_produk=$id
");

echo "<script>
    alert('Data berhasil diupdate!');
    window.location='index.php';
</script>";
?>