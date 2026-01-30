<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarik Tunai</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 300px;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #1C325B;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #85A98F;
        }

        .message {
            margin-top: 20px;
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tarik Tunai</h2>
        <form action="" method="POST">
            <label for="jumlah">Masukkan Jumlah:</label><br>
            <input type="number" id="jumlah" name="jumlah" placeholder="Contoh: 100000" required><br>
            <button type="submit">Tarik</button>
        </form>

        <?php
        // Logika PHP untuk memproses tarik tunai
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $jumlah = intval($_POST['jumlah']); // Mengonversi input menjadi integer

            if ($jumlah > 0) {
                echo "<div class='message'>";
                echo "<p>Transaksi Berhasil!</p>";
                echo "<p>Anda telah menarik tunai sebesar Rp" . number_format($jumlah, 0, ',', '.') . ".</p>";
                echo "</div>";
            } else {
                echo "<div class='message' style='color: red;'>";
                echo "<p>Jumlah tidak valid. Silakan coba lagi.</p>";
                echo "</div>";
            }
        }
        ?>
    </div>
</body>
</html>
