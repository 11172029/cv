<?php
include("config.php");

if(isset($_POST["kirim"])) {
    $nama =$_POST["nama"];
    $email =$_POST["email"];
    $pesan =$_POST["pesan"];

    $sql = "INSERT INTO pengirim (nama, email, pesan) VALUE ('$nama', '$email', '$pesan')";
    $query = mysqli_query($db, $sql);

    if( $query ) {
        
        header('Location: index.php?status=sukses');
    } else {
       
        header('Location: index.php?status=gagal');
    }


} else {
    die("Akses dilarang...");
}

?>