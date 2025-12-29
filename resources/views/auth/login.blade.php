<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem REMCO</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pengawas-modern.css') }}">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
            background: #f3f7ff;
            overflow: hidden; /* Prevent scrollbars */
        }

        .container-login {
            display: flex;
            height: 100vh;
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 0;
        }

        /* Advanced Animations */
        @keyframes slideInLeft {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes logoBigToSmall {
            0% { transform: scale(5); opacity: 0; }
            60% { transform: scale(0.8); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }

        @keyframes popIn {
            0% { transform: scale(0.5); opacity: 0; }
            70% { transform: scale(1.05); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        @keyframes fadeInUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .left-box {
            width: 45%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: white;
            padding: 40px;
            position: relative;
            overflow: hidden;
            animation: slideInLeft 1s cubic-bezier(0.23, 1, 0.32, 1) forwards;
            z-index: 10;
        }

        .left-box::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 60%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .left-box img {
            width: 180px;
            margin-bottom: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            position: relative;
            z-index: 2;
            /* Combine animations: Entrance then Float */
            animation: logoBigToSmall 1.2s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards, float 3s ease-in-out infinite 1.2s;
        }

        .left-box img:hover {
            transform: scale(1.05);
        }

        .left-box h2 {
            font-size: 32px;
            font-weight: 700;
            text-align: center;
            line-height: 1.4;
            position: relative;
            z-index: 2;
            text-shadow: 0 2px 10px rgba(0,0,0,0.1);
            opacity: 0;
            animation: fadeInUp 1s ease-out forwards 1s;
        }

        /* KANAN */
        .right-box {
            width: 55%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: #F0F8FF;
            animation: slideInRight 1s cubic-bezier(0.23, 1, 0.32, 1) forwards;
        }

        .form-card {
            width: 100%;
            max-width: 450px;
            background: rgba(255, 255, 255, 0.95);
            padding: 40px 50px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(102, 126, 234, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(10px);
            opacity: 0;
            animation: popIn 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards 0.8s;
        }

        .form-card h3 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 30px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }

        .input-group {
            margin-bottom: 20px;
            opacity: 0;
            animation: fadeInUp 0.5s ease-out forwards;
        }

        .input-group:nth-child(3) { animation-delay: 1.2s; } /* Email */
        .input-group:nth-child(4) { animation-delay: 1.4s; } /* Password */

        .input-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #2E5C8A;
        }

        .input-group input {
            width: 100%;
            padding: 14px 18px;
            border-radius: 12px;
            border: 2px solid #E3F2FD;
            outline: none;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #fff;
            color: #2C3E50;
        }

        .input-group input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            opacity: 0;
            animation: popIn 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards 1.6s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .error-message {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            border-left: 4px solid #dc3545;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #721c24;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: popIn 0.5s ease-out forwards 1s;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container-login {
                flex-direction: column;
                height: auto;
                min-height: 100vh;
            }

            .left-box {
                width: 100%;
                padding: 40px 20px;
                min-height: 300px;
                animation: slideInLeft 0.8s ease-out forwards;
            }

            .right-box {
                width: 100%;
                padding: 30px 20px;
                flex: 1;
                animation: slideInRight 0.8s ease-out forwards;
            }

            .form-card {
                padding: 30px;
                box-shadow: none;
                background: transparent;
                border: none;
            }
        }
    </style>
</head>

<body>

<div class="container-login">

    <!-- Bagian Kiri -->
    <div class="left-box">
        <img src="https://media.licdn.com/dms/image/v2/D560BAQF5RFMlJsZLQg/company-logo_200_200/company-logo_200_200/0/1738914077873?e=2147483647&v=beta&t=d-5abQICQ6u0peEu2UBVaSyd7kI1cJzUaMceZdiSWc4"
             alt="Logo REMCO">

        <h2>Selamat Datang di Sistem<br><strong>REMCO Palembang</strong></h2>
    </div>

    <!-- Bagian Kanan -->
    <div class="right-box">
        <form method="POST" action="/login" class="form-card">
            @csrf
            <h3>Login</h3>

            @if(session('error'))
                <div class="error-message">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Masukkan email..." required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password..." required>
            </div>

            <button type="submit" class="btn-login">Masuk</button>
        </form>
    </div>

</div>

</body>
</html>
