<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Laravel</title>
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea, #00c6ff);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            width: 360px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
            color: #fff;
            animation: fadeIn 1s ease-in-out;
        }

        h1 {
            margin-bottom: 5px;
            font-size: 28px;
        }

        h2 {
            margin: 0;
            font-size: 14px;
            opacity: 0.8;
        }

        .info {
            margin-top: 25px;
            text-align: left;
        }

        .info p {
            margin: 10px 0;
            font-size: 15px;
        }

        .label {
            font-weight: bold;
            color: #e0e0e0;
        }

        .footer {
            margin-top: 25px;
            font-size: 12px;
            opacity: 0.7;
        }

        /* efek hover */
        .card:hover {
            transform: translateY(-5px);
            transition: 0.3s;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

<div class="card">
    <h1>Selamat Datang 👋</h1>
    <h2>UNIVERSITAS METHODIST INDONESIA</h2>

    <div class="info">
        <p><span class="label">Nama:</span> Gita Perbina Br Tarigan</p>
        <p><span class="label">NPM:</span> 224520006</p>
        <p><span class="label">Aplikasi:</span> Laravel 12</p>
    </div>

    <div class="footer">
        © 2026 - Tugas Pemrograman Web
    </div>
</div>

</body>
</html>