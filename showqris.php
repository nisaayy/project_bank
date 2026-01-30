<!DOCTYPE html>
<html lang="id">
<head>
    <style>
        /* Gaya untuk halaman */
    body {
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        background-color: #f0f0f0;
        font-family: Arial, sans-serif;
    }

    /* Gaya untuk kotak utama */
    .card {
        width: 350px; /* Lebar kotak */
        padding: 20px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        text-align: center;
        display: flex;
        flex-direction: column; /* Elemen disusun vertikal */
        align-items: center; /* Tengah secara horizontal */
        gap: 20px; /* Jarak antar elemen */
    }

    /* Gaya logo aplikasi */
    .logo {
        width: 100px;
        height: auto;
    }

    /* Gaya gambar QRIS */
    .qris-image {
        width: 200px;
        height: auto;
    }

    /* Gaya tombol kembali */
    .back-btn {
        padding: 10px 20px;
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 14px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .back-btn:hover {
        background-color: #0056b3;
    }

    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman QRIS</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="card">
        <img src="foto/tafa_logo.png" alt="Logo Aplikasi" class="logo">
        <img src="foto/code.png" alt="QRIS" class="qris-image">
        <button class="back-btn" onclick="window.history.back()">Kembali</button>
    </div>
</body>
</html>
