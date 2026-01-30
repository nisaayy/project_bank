<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $username = $_POST['username']; 
    $password = $_POST['password']; 
    // Proses validasi login 
    if ($username == "admin" && $password == "password") {
        echo "<p>Login berhasil. Selamat datang, $username!</p>";
    } else { 
        echo "<p>Username atau password salah. Silakan coba lagi.</p>"; 
    } 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Masuk</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: url('foto/uang.jpg') no-repeat center center;
            background-size: cover; /* Agar gambar memenuhi seluruh layar */
            font-family: Arial, sans-serif;
        }
        .container {
            text-align: center;
            background-color: white;
            padding: 50px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 300px;
            display: flex;
            flex-direction: column; /* Agar konten disusun vertikal */
            align-items: center;    /* Memastikan semua elemen di tengah */
        }
        .logo {
            width: 200% center;          /* Menggunakan 100% lebar container */
            max-width: 900px center;     /* Maksimal ukuran logo diperbesar */
            height: 25vh;               /* Agar proporsi tetap */
            margin-bottom: 20px;         /* Memberi jarak bawah */
        }

        h2 {
            margin: 10px auto;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 2px solid #ccc;
            border-radius: 10px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #22177A;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #85A98F;
        }
        .footer {
            margin-top: 15px;
            font-size: 12px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="foto/tafanew.png" alt="Logo Aplikasi" class="logo">
        <h2>MASUK AKUN ADMIN</h2>
        <form action="" method="POST">
            <input type="text" placeholder="Username" name="username" required>
            <input type="password" placeholder="Password" name="password" required>
            <button type="submit" name="submit">Masuk Sekarang</button>
        </form>
    </div>
</body>
</html>
