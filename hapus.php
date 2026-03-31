<?php
include 'koneksi.php';
include 'function.php';

$id = $_GET['id'];
hapusProduk($conn, $id);

header("Location: index.php");
?>