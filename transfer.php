<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            color: #333;
        }

        .container {
            max-width: 600px;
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

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }

        select, input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button {
            display: block;
            width: 100%;
            padding: 10px;
            background: #28a745;
            color: white;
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
            font-weight: bold;
            margin-top: 20px;
        }

        .message.success {
            color: #28a745;
        }

        .message.error {
            color: #dc3545;
        }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transfer Antar Bank</title>
</head>
<body>
    <div class="container">
        <h1>Transfer Antar Bank</h1>

        <!-- Pilih Bank -->
        <div class="form-group">
            <label for="bank-pengirim">Bank Pengirim:</label>
            <select id="bank-pengirim" name="bank-pengirim">
                <option value="Akun A">...</option>
                <option value="Akun A">Tafa Bank</option>
            </select>
        </div>

        <div class="form-group">
            <label for="bank-penerima">Bank Penerima:</label>
            <select id="bank-penerima" name="bank-penerima">
                <option value="Akun A">...</option>
                <option value="Akun B">Tabi Bank</option>
                <option value="Akun D">Hello Bank</option>
            </select>
        </div>

        <!-- Jumlah Transfer -->
        <form id="transfer-form">
            <div class="form-group">
                <label for="amount">Jumlah Transfer (Rp):</label>
                <input type="number" id="amount" name="amount" min="1" required>
            </div>
            <button type="submit">Transfer</button>
        </form>

        <!-- Pesan -->
        <p id="message" class="message"></p>
    </div>

    <script>
        document.getElementById('transfer-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const messageElem = document.getElementById('message');
            const bankPengirim = document.getElementById('bank-pengirim').value;
            const bankPenerima = document.getElementById('bank-penerima').value;
            const jumlahTransfer = parseInt(document.getElementById('amount').value);

            // Simulasi saldo (Anda bisa mengganti dengan data dari server atau PHP jika diperlukan)
            let saldo = {
                "Akun A": 5000000,
                "Akun C": 4000000,
                "Akun B": 3000000,
                "Akun D": 2000000
            };

            if (bankPengirim === bankPenerima) {
                messageElem.textContent = 'Transfer gagal! Akun pengirim dan penerima tidak boleh sama.';
                messageElem.className = 'message error';
                return;
            }

            if (jumlahTransfer > 0 && jumlahTransfer <= saldo[bankPengirim]) {
                saldo[bankPengirim] -= jumlahTransfer;
                saldo[bankPenerima] += jumlahTransfer;

                messageElem.textContent = `Transfer berhasil sebesar Rp ${jumlahTransfer.toLocaleString('id-ID')} dari ${bankPengirim} ke ${bankPenerima}!`;
                messageElem.className = 'message success';
            } else {
                messageElem.textContent = 'Transfer gagal! Pastikan jumlah transfer valid dan saldo mencukupi.';
                messageElem.className = 'message error';
            }
        });
    </script>
</body>
</html>

