<?php
include "koneksi.php";

$id = $_POST['id_pinjaman'];
$jumlah = $_POST['jumlah'];

mysqli_query($conn,
"INSERT INTO transaksi VALUES(NULL,'$id',NOW(),'$jumlah')"
);

$cek = mysqli_query($conn,
"SELECT 
    p.jumlah,
    IFNULL(SUM(t.jumlah),0) AS total
 FROM pinjaman p
 LEFT JOIN transaksi t ON p.id_pinjaman=t.id_pinjaman
 WHERE p.id_pinjaman='$id'
 GROUP BY p.id_pinjaman"
);

$d=mysqli_fetch_assoc($cek);

if($d['total'] >= $d['jumlah']){
    mysqli_query($conn,
    "UPDATE pinjaman SET status='LUNAS' WHERE id_pinjaman='$id'");

    $p = mysqli_query($conn,
    "SELECT id_peminjam FROM pinjaman WHERE id_pinjaman='$id'");
    $pm = mysqli_fetch_assoc($p);

    mysqli_query($conn,
    "INSERT INTO notifikasi VALUES
    (NULL,'{$pm['id_peminjam']}',
    'Pinjaman Anda sudah LUNAS',
    'BELUM_DIBACA',NOW())");
}



echo "OK";
?>



