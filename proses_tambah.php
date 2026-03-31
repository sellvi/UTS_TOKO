<?php
include 'koneksi.php';
include 'function.php';

if(tambahProduk($conn, $_POST)) {
    echo "<script>
        alert('Data berhasil ditambahkan!');
        window.location='index.php';
    </script>";
}
?>