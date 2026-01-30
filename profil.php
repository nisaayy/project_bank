<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna</title>
    <style>
        /* Global Styles */
    body {
        font-family: 'Roboto', Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f4f7fc;
    }

    .profile-container {
        max-width: 400px;
        margin: 50px auto;
        background-color: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    /* Header Section */
    .header {
        display: flex;
        align-items: center;
        padding: 20px;
        background-color: #0057D8;
        color: #ffffff;
        font-size: 18px;
        font-weight: bold;
    }

    .back-arrow {
        font-size: 24px;
        margin-right: 10px;
        cursor: pointer;
        transition: color 0.3s;
    }

    .back-arrow:hover {
        color: #dcdcdc;
    }

    /* Profile Card */
    .profile-card {
        text-align: center;
        padding: 30px 20px;
        background-color: #0078D7;
        color: #ffffff;
        position: relative;
    }

    .avatar {
        width: 100px;
        height: 100px;
        margin: 0 auto 10px;
        border-radius: 50%;
        background-color: #ffffff;
        color: #0078D7;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        font-weight: bold;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    /* Points Section */
    .points-section {
        display: flex;
        align-items: center;
        padding: 20px;
        border-bottom: 1px solid #eeeeee;
        background-color: #f9fafc;
    }

    .points-logo img {
        width: 40px;
        margin-right: 10px;
    }

    .points-text h3 {
        font-size: 18px;
        color: #333333;
        font-weight: bold;
    }

    /* Details Section */
    .details-section {
        padding: 20px;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #eeeeee;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-title {
        font-size: 16px;
        color: #555555;
    }

    .detail-value {
        font-size: 16px;
        color: #333333;
        font-weight: bold;
    }

    /* Hover Effects */
    .detail-item:hover .detail-title {
        color: #0078D7;
        transition: color 0.3s;
    }

    .detail-item:hover .detail-value {
        color: #0057D8;
        transition: color 0.3s;
    }
    </style>
</head>
<body>
    <div class="profile-container">
        <!-- Header -->
        <div class="header">
            <div class="back-arrow">&#8592;</div>
            <div class="title">Profil Pengguna</div>
        </div>

        <!-- Profile Card -->
        <div class="profile-card">
            <div class="avatar">AZMA</div>
            <h2>abid zidan maulana asykar</h2>
        </div>

        <!-- Details Section -->
        <div class="details-section">
            <div class="detail-item">
                <div class="detail-title">Nomor Handphone</div>
                <div class="detail-value">085217943262</div>
            </div>
            <div class="detail-item">
                <div class="detail-title">Alamat Email</div>
                <div class="detail-value">abidzidanmaulana@gmail.com</div>
            </div>
            <div class="detail-item">
                <div class="detail-title">No Rekening</div>
                <div class="detail-value">234110601001</div>
            </div>
            <div class="detail-item">
                <div class="detail-title">Alamat</div>
                <div class="detail-value">Pemalang</div>
            </div>
        </div>
    </div>
</body>
</html>