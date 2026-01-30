<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $username = $_POST['username']; 
    $password = $_POST['password']; 
    // Proses validasi login 
    if ($username == "admin" && $password == "password") {
        echo "<p>Login berhasil. Selamat datang, $username!</p>";
    } else { 
        echo "<p>Username atau password salah. Silakan coba lagi.</p>"; } } 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <style>
        .body{
            background-color: black;
            }


            .container {
                max-width: 400px;
                margin: auto;
                padding: 25px;
                background: blanchedalmond;
                border-radius: 10px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                text-align: center;
                margin-top: 100px;
            }

            .akun {
                margin: left;
                color: black;
                border: none;
                border-radius: 5px;
                cursor: pointer;
            }

            .logo { 
                width: 100px;
                margin-bottom: 35px;
                height: 50px;
                width: 75px;
                margin-left: 20px;
            }

            .login-form {
                display: flex;
                flex-direction: column;
            }

            .form-group {
                margin-bottom: 10px;
                text-align: left;
            }

            label {
                margin-bottom: 5px;
                display: block;
            }

            input {
                width: 100%;
                padding: 10px;
                border: 1px solid #ccc;
                border-radius: 4px;
            }

            .login-button {
                padding: 10px;
                background-color: #007BFF;
                color: white;
                border: none;
                border-radius: 5px;
                cursor: pointer;
            }

            .login-button:hover {
                background-color: #0056b3;
            }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login M-Banking</title>
</head>
<body>
    <div class="container">
        <header>
            <img src="foto/tafa logo.png" alt="Logo Aplikasi" class="logo">
        </header>

        <form class="login-form" method="post" action="utama.html">
            <div class="form">
                <label for="Login"> LOGIN </label> 
            </div>
            <div class="form-group">
                <label for="username">Username : </label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-group">
                <label for="password">Password : </label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="login-button">Login</button>

            <div class="akun-form">
                <label for="tidak Punya Akun">Belum Punya Akun</label>
                
            </div>
        </form>
    </div>
</body>

</html>

