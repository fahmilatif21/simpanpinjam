<?php
include "koneksi.php";

$id=$_POST['id'];
$j=$_POST['jumlah'];

$cek=mysqli_query($conn,
"SELECT * FROM pinjaman WHERE id_peminjam='$id' AND status='BELUM_LUNAS'");

if(mysqli_num_rows($cek)>0){
    echo "DITOLAK";
}else{
    mysqli_query($conn,
    "INSERT INTO pinjaman VALUES(NULL,'$id',NOW(),'$j','BELUM_LUNAS')");
    echo "OK";
}
?>

