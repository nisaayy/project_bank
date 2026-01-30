<!DOCTYPE html>
<html lang="id">
<head>
    <style>
        body {
        font-family: Arial, sans-serif;
        background-color: #f9f9f9;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
        }

        .card {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 20px;
        text-align: center;
        width: 300px;
        }

        .logo {
        width: 100px;
        height: auto;
        margin-bottom: 10px;
        }

        h2 {
        font-size: 18px;
        color: #333;
        margin-bottom: 10px;
        }

        p {
        font-size: 16px;
        color: #555;
        margin: 5px 0;
        }

        .options {
        margin: 15px 0;
        }

        .option-btn {
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 5px;
        padding: 10px 20px;
        font-size: 14px;
        cursor: pointer;
        margin: 5px;
        }

        .option-btn:hover {
        background-color: #0056b3;
        }

        .back-btn {
        background-color: #6c757d;
        color: white;
        border: none;
        border-radius: 5px;
        padding: 10px 20px;
        font-size: 14px;
        cursor: pointer;
        margin-top: 15px;
        }

        .back-btn:hover {
        background-color: #5a6268;
        }

    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Rekening</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <img src="foto/tafa logo.png" alt="" class="logo">
        <h2>Scan</h2>
        <p><strong></strong></p>
        <div class="options">
            <button class="option-btn" onclick="scanQris()">Scan QRIS</button>
            <a href="./showqris.php">
                <button class="option-btn">Show QRIS</button>
            </a>
        </div>
        <button class="back-btn" onclick="window.history.back()">Kembali</button>
    </div>

    <script>
        function scanQris() {
            alert('Fitur Scan QRIS akan dijalankan.');
        }

        function showQris() {
            alert('Menampilkan QRIS.');
            // Anda dapat menambahkan logika untuk menampilkan gambar QRIS atau halaman QRIS di sini.
        }
    </script>
</body>

</html>
