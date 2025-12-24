<?php
include "koneksi.php";

$q = mysqli_query($conn,"
SELECT p.id_pinjaman, pm.nama, p.jumlah, p.status
FROM pinjaman p
JOIN peminjam pm ON p.id_peminjam=pm.id_peminjam
");

$data=[];
while($r=mysqli_fetch_assoc($q)){
    $data[]=$r;
}
echo json_encode($data);
?>
