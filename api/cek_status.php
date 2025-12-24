<?php
include "koneksi.php";
$id = $_GET['id'];

$q = mysqli_query($conn,
"SELECT * FROM pinjaman WHERE id_peminjam='$id' AND status='BELUM_LUNAS'");

echo json_encode(["belum_lunas"=>mysqli_num_rows($q)]);
?>
