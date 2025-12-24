<?php
include "koneksi.php";

$user = $_POST['username'];
$pass = $_POST['password'];

$q = mysqli_query($conn,
    "SELECT * FROM peminjam WHERE username='$user' AND password='$pass'"
);

if(mysqli_num_rows($q)>0){
    $d = mysqli_fetch_assoc($q);
    echo json_encode(["status"=>"ok","id"=>$d['id_peminjam']]);
}else{
    echo json_encode(["status"=>"gagal"]);
}
?>
