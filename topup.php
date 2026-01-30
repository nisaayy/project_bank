<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Up Saldo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #444;
        }
        form {
            margin-top: 20px;
        }
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #28a745;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #218838;
        }
        .message {
            text-align: center;
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Top Up Saldo</h1>

        <?php
        // Saldo awal
        $saldo = 100000;

        // Proses top up jika form dikirim
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $topupAmount = intval($_POST['amount']); // Jumlah top up

            if ($topupAmount > 0) {
                $saldo += $topupAmount;
                echo "<p class='message' style='color: green;'>Top up berhasil! Saldo Anda sekarang: Rp " . number_format($saldo) . "</p>";
            } else {
                echo "<p class='message' style='color: red;'>Top up gagal! Masukkan jumlah yang valid.</p>";
            }
        }
        ?>

        <form method="POST">
            <label for="amount">Masukkan Jumlah Top Up (Rp):</label>
            <input type="number" id="amount" name="amount" min="1" required>
            <button type="submit">Top Up</button>
        </form>

        <p class="message">Saldo Anda saat ini: Rp <?php echo number_format($saldo); ?></p>
    </div>
</body>
</html>