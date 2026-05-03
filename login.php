<?php
session_start();
include "koneksi.php";

// IMPORT PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $data = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($data);

    if($user && password_verify($password, $user['password'])){

        // GENERATE OTP
        $otp = rand(100000,999999);
        $expired = date("Y-m-d H:i:s", strtotime("+5 minutes"));

        mysqli_query($conn,"UPDATE users 
        SET otp='$otp', otp_expired='$expired' 
        WHERE email='$email'");

        $_SESSION['email'] = $email;

        // ======================
        // KIRIM EMAIL
        // ======================
        $mail = new PHPMailer(true);

        try {
            // SERVER SMTP (GMAIL)
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'muhammadrizalmuliawan01@gmail.com'; // ganti
            $mail->Password   = 'yjdl dkfx ikzt qjyf';          // ganti (BUKAN password gmail)
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            // PENGIRIM
            $mail->setFrom('muhammadrizalmuliawan01@gmail.com', 'OTP Login');
            $mail->addAddress($email);

            // ISI EMAIL
            $mail->isHTML(true);
            $mail->Subject = 'Kode OTP Login';
            $mail->Body    = "<h2>Kode OTP kamu: $otp</h2>
                              <p>Berlaku 5 menit</p>";

            $mail->send();

            header("Location: otp.php");

        } catch (Exception $e) {
            echo "Gagal kirim email: {$mail->ErrorInfo}";
        }

    } else {
        echo "Login gagal";
    }
}
?>