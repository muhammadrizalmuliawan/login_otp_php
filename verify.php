<?php
session_start();
include "koneksi.php";

$email = $_SESSION['email'];
$otp_input = $_POST['otp'];

$data = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($data);

if($user){
    if($user['otp'] == $otp_input){

        // cek expired
        if(strtotime($user['otp_expired']) > time()){
            $_SESSION['login'] = true;
            header("Location: https://www.google.com");
        } else {
            echo "OTP sudah expired!";
        }

    } else {
        echo "OTP salah!";
    }
}
?>