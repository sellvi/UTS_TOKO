<?php
function getProduk($conn) {
    return mysqli_query($conn, "SELECT * FROM produk");
}

function tambahProduk($conn, $data) {
    $nama = $data['nama_produk'];
    $harga = $data['harga'];
    $stok = $data['stok'];
    $deskripsi = $data['deskripsi'];

    $query = "INSERT INTO produk 
              VALUES (NULL, '$nama', '$harga', '$stok', '$deskripsi', NOW())";

    return mysqli_query($conn, $query);
}

function hapusProduk($conn, $id) {
    return mysqli_query($conn, "DELETE FROM produk WHERE id_produk=$id");
}
?>