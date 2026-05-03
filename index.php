<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login OTP</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 350px;
            background: #1e293b;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
            color: white;
        }

        h2 {
            text-align: center;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: none;
            border-radius: 8px;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            background: #38bdf8;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #0ea5e9;
        }

        .toggle {
            text-align: center;
            margin-top: 15px;
            cursor: pointer;
            color: #38bdf8;
        }

        .form {
            display: none;
        }

        .active {
            display: block;
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- SIGN IN -->
        <form id="signin" class="form active" action="login.php" method="POST">
            <h2>Sign In</h2>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="login">Login</button>

            <div class="toggle" onclick="showSignup()">
                Belum punya akun? Sign Up
            </div>
        </form>

        <!-- SIGN UP -->
        <form id="signup" class="form" action="register.php" method="POST">
            <h2>Sign Up</h2>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="register">Daftar</button>

            <div class="toggle" onclick="showSignin()">
                Sudah punya akun? Sign In
            </div>
        </form>

    </div>

    <script>
        function showSignup() {
            document.getElementById('signin').classList.remove('active');
            document.getElementById('signup').classList.add('active');
        }

        function showSignin() {
            document.getElementById('signup').classList.remove('active');
            document.getElementById('signin').classList.add('active');
        }
    </script>

</body>

</html>