<?php
// --- BACKEND PHP (Simulasi tanpa Database) ---
$message = "";
$status_class = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mengambil data dari input form
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Logika simulasi login sederhana
    if (!empty($username) && !empty($password)) {
        $message = "Login Berhasil! Selamat datang, <b>" . htmlspecialchars($username) . "</b> (Simulasi Backend PHP).";
        $status_class = "success-msg";
    } else {
        $message = "Username dan Password wajib diisi!";
        $status_class = "error-msg";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Agrilink ID</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        /* --- INTEGRASI CSS (style1.css) --- */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            /* Background menggunakan URL Unsplash dari file CSS kamu */
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=1932&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .navbar {
            width: 100%;
            padding: 10px 40px;
            background: rgba(0, 0, 0, 0.4);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            backdrop-filter: blur(6px);
            z-index: 1000;
        }

        nav h2.logo a {
            text-decoration: none;
            color: greenyellow;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        nav ul {
            list-style: none;
            display: flex;
        }

        nav ul li {
            margin-left: 2rem;
        }

        nav ul li a {
            font-weight: bold;
            color: white;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
            padding: 8px 15px;
            border-radius: 5px;
        }

        nav ul li a:hover, nav ul li a.active {
            background-color: green;
        }

        .wrapper {
            width: 90%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            color: #fff;
            border-radius: 15px;
            padding: 30px 40px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
            margin-top: 80px;
        }

        .wrapper h1 {
            font-size: 32px;
            text-align: center;
            color: greenyellow;
            margin-bottom: 20px;
        }

        /* Pesan Notifikasi PHP */
        .msg-box {
            padding: 10px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
        }
        .success-msg { background: rgba(173, 255, 47, 0.2); border: 1px solid greenyellow; }
        .error-msg { background: rgba(255, 0, 0, 0.2); border: 1px solid red; }

        .input-box {
            position: relative;
            width: 100%;
            height: 50px;
            margin: 20px 0;
        }

        .input-box input {
            width: 100%;
            height: 100%;
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 40px;
            font-size: 16px;
            color: #fff;
            padding: 0 45px 0 20px;
            outline: none;
        }

        .input-box input::placeholder { color: #fff; }

        .input-box i {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            margin: -10px 0 20px;
        }

        .remember-forgot a { color: #fff; text-decoration: none; }
        .remember-forgot a:hover { text-decoration: underline; color: greenyellow; }

        .btn {
            width: 100%;
            height: 45px;
            background: #fff;
            border: none;
            border-radius: 40px;
            cursor: pointer;
            font-size: 16px;
            color: #333;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn:hover {
            background: greenyellow;
            transform: scale(1.02);
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
        }

        .register-link a {
            color: greenyellow;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <nav>
        <div class="navbar">
            <h2 class="logo">
                <a href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-leaf-fill" viewBox="0 0 16 16">
                        <path d="M1.4 1.7c.217.289.65.84 1.725 1.274 1.093.44 2.885.774 5.834.528 2.02-.168 3.431.51 4.326
                        1.556C14.161 6.082 14.5 7.41 14.5 8.5q0 .344-.027.734C13.387 8.252 11.877 7.76 10.39 7.5c-2.016-.288-4.188-.445-5.59-2.045-.142-.162-.402-.102-.379.112.108.985 1.104 1.82 1.844 2.308 2.37 1.566
                        5.772-.118 7.6 3.071.505.8 1.374 2.71.75 4.292.07.298-.066.611-.354.715a.7.7 0 0 1-.161.042 1 1 0 0 1-1.08-.794c-.13-.97-.396-1.913-.868-2.77C12.173 13.386 10.565 14 8 14c-1.854
                        0-3.32-.544-4.45-1.435-1.124-.887-1.566-2.072-1.566-3.3760-1.25.431-2.457 1.206-3.415.753-.93 1.84-1.55
                        3.09-1.801.124-.025.13-.195.008-.231C4.853.52 3.167 3.535 1.85 4.292c-.22.127-.473-.082-.378-.312.443-1.082 1.34-2.14 2.684-2.836A3 3 0 0 1 1.4 1.7"/>
                    </svg> Agrilink ID
                </a>
            </h2>
            <ul class="menu">
                <li><a href="#">Cuaca</a></li>
                <li><a href="#">Edukasi</a></li>
                <li><a href="#" class="active">Masuk</a></li>
                <li><a href="#">Daftar</a></li>
            </ul>
        </div>
    </nav>

    <div class="wrapper">
        <form action="" method="POST">
            <h1>Login</h1>

            <?php if ($message != ""): ?>
                <div class="msg-box <?php echo $status_class; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <div class="input-box">
                <input type="text" name="username" placeholder="Username" required>
                <i class="bi bi-person-fill"></i>
            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="Password" required>
                <i class="bi bi-lock-fill"></i>
            </div>
            <div class="remember-forgot">
                <label><input type="checkbox"> Ingat Saya</label>
                <a href="#">Lupa Password?</a>
            </div>
            <button type="submit" class="btn">Masuk</button>
            <div class="register-link">
                <p>Belum punya akun? <a href="#">Daftar Sekarang</a></p>
            </div>
        </form>
    </div>
</body>
</html>