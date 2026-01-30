<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tafa Bank</title>
    <style>
        /* Reset dan gaya dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f0f0f0;
        }

        /* Header */
        .header {
            background-color: #21007c;
            color: white;
            display: flex;
            align-items: center;
            padding: 20px;
            justify-content: space-between;
        }

        .logo {
            height: 100px;
        }

        .welcome-text {
            font-size: 25px;
        }

        .notification-icon {
            height: 30px;
            cursor: pointer;
        }

        /* Bagian fitur */
        .feature-section {
            display: flex;
            justify-content: space-around;
            margin: 30px 0;
        }

        .feature {
            text-align: center;
        }

        .feature-icon {
            height: 50px;
            margin-bottom: 10px;
            cursor: pointer;
        }

        /* Bagian pemasukan dan pengeluaran */
        .income-expense-section {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
        }

        .box {
            background-color: #e0f7fa;
            padding: 25px;
            border-radius: 10px;
            width: 40%;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .label {
            font-size: 16px;
            font-weight: bold;
        }

        .amount-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
        }

        .amount {
            font-size: 18px;
        }

        .hide-btn {
            background-color: #0066cc;
            color: white;
            border: none;
            padding: 7px 7px;
            border-radius: 5px;
            cursor: pointer;
        }

        /* Bagian profil */
        .profile-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 40px;
        }

        .profile-icon {
            height: 50px;
            margin-bottom: 10px;
            cursor: pointer;
            border-radius: 30px;
        }

        /* Info Saldo */
        .saldo-container {
            background-color: #02315e;
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            width: 500px;
            margin: 50px auto; /* Tengah di halaman */
        }

        .saldo {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
        }

        #toggle-checkbox {
            display: none;
        }

        #saldo-text {
            font-size: 1.5em;
        }

        #toggle-checkbox:not(:checked) ~ #saldo-text {
            content: "Rp *.";
            color: white;
        }

        #toggle-checkbox:checked ~ #saldo-text {
            content: "Rp 1.234.567"; /* Ganti dengan saldo asli */
        }

        .toggle-label {
            background-color: white;
            color: #0053a0;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <img src="foto/logotafa.png" class="logo">
        <span class="welcome-text">Selamat Datang, Kevin!</span>
        <img src="foto/lonceng.jpg" alt="Notifikasi" class="notification-icon">
    </div>

    <div class="saldo-container" id="saldo">
        <h2>Saldo Rekening Utama</h2>
        <div class="saldo">
            <!-- Checkbox -->
            <input type="checkbox" id="toggle-checkbox">
            <!-- Saldo Teks -->
            <span id="saldo-text"></span>
            <label for="toggle-checkbox" class="toggle-label">👁</label>
        </div>
    </div>
    
    <style>
        /* Container untuk saldo */
        /* .saldo-container {
            background-color: #02315e;
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            width: 300px;
            margin: 30px auto;
        } */
    
        /* Flexbox untuk tata letak elemen */
        .saldo {
            display: flex;
            align-items: center;
            justify-content: flex-start; /* Membuat elemen mulai dari kiri */
            gap: 10px; /* Jarak antar elemen */
            margin-top: 20px;
        }
    
        /* Label untuk logo mata */
        .toggle-label {
            cursor: pointer;
            font-size: 20px; /* Ukuran logo mata */
        }
    
        /* Teks saldo */
        #saldo-text {
            font-size: 18px;
            text-align: left;
            flex-grow: 1;
        }
    
        /* Checkbox disembunyikan */
        #toggle-checkbox {
            display: none;
        }
    
        /* Default saldo tersembunyi */
        #saldo-text::after {
            content: "Rp *.";
        }
    
        /* Saldo asli saat checkbox aktif */
        #toggle-checkbox:checked ~ #saldo-text::after {
            content: "Rp 2.000.000";
        }
    </style>
    

    </style>
    <!-- Fitur -->
    <div class="feature-section">
        <div class="feature">
            <a href="./transfer.php">
                <img src="foto/transfer.jpg" class="feature-icon"><br>
                <span>Transfer</span>
            </a>
        </div>
        <div class="feature">
            <a href="./topup.php">
            <img src="foto/topUp.jpg" class="feature-icon"><br>
            <span>Top-Up</span>
            </a>
        </div>
        <div class="feature">
            <a href="./qris.php">
                <img src="foto/tariktunai.jpg" class="feature-icon"><br>
                <span>Tarik Tunai</span>
            </a>
        </div>
        <div class="feature">
            <a href="./info saldo.php">
                <img src="foto/informasi_saldo.jpg" class="feature-icon"><br>
                <span>Info Saldo</span> 
            </a>
        </div>
    </div>

    <!-- Pemasukan dan Pengeluaran -->
    <div class="income-expense-section">
        <div class="box">
            <span class="label">Pemasukan</span>
            <div class="amount-row">
                <span class="amount">Rp. 5.000.000</span>
                <button class="hide-btn">Sembunyikan</button>
            </div>
        </div>
        <div class="box">
            <span class="label">Pengeluaran</span>
            <div class="amount-row">
                <span class="amount">Rp. 3.000.000</span>
                <button class="hide-btn">Sembunyikan</button>
            </div>
        </div>
    </div>

    <!-- Profil -->
    <div class="profile-section">
        <a href="./profil.php">
        <img src="foto/profil.jpg" alt="Profil" class="profile-icon">
        <span>Profil</span>
        </a>
    </div>
</body>
</html>