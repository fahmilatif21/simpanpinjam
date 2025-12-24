<?php
include "koneksi.php";

$user = $_POST['username'];
$pass = $_POST['password'];

$q = mysqli_query($conn,
"SELECT * FROM karyawan WHERE username='$user' AND password='$pass'");

if(mysqli_num_rows($q)>0){
    echo json_encode(["status"=>"ok"]);
}else{
    echo json_encode(["status"=>"gagal"]);
}
?>
