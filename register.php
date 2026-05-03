<?php
include "koneksi.php";

if(isset($_POST['register'])){
    $email = $_POST['email'];
    $password = $_POST['password']; // TANPA HASH

    $cek = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Email sudah terdaftar!');window.location='index.php';</script>";
    } else {
        mysqli_query($conn,"INSERT INTO users (email,password) 
        VALUES ('$email','$password')");

        echo "<script>alert('Registrasi berhasil!');window.location='index.php';</script>";
    }
}
?>