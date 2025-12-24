<?php
include "koneksi.php";
$id=$_GET['id'];

$q=mysqli_query($conn,
"SELECT * FROM notifikasi 
 WHERE id_peminjam='$id' AND status='BELUM_DIBACA'");

$data=[];
while($r=mysqli_fetch_assoc($q)){
    $data[]=$r;
}
echo json_encode($data);
?>
