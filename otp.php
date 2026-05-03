<?php
session_start();

if(!isset($_SESSION['email'])){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verifikasi OTP</title>
    <style>
        body{
            font-family:Arial;
            background:#0f172a;
            color:white;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }
        .box{
            background:#1e293b;
            padding:30px;
            border-radius:10px;
            width:300px;
            text-align:center;
        }
        input{
            width:100%;
            padding:10px;
            margin:10px 0;
            border:none;
            border-radius:5px;
        }
        button{
            width:100%;
            padding:10px;
            background:#38bdf8;
            border:none;
            color:white;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Masukkan OTP</h2>

    <form action="verify.php" method="POST">
        <input type="text" name="otp" placeholder="Masukkan OTP" required>
        <button type="submit">Verifikasi</button>
    </form>

</div>

</body>
</html>