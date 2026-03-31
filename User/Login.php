<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScrapShot - Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-gradient: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            --card-bg: white;
            --text: #1b5e20;
            --text-secondary: #555;
            --header-gradient: linear-gradient(135deg, #4caf50 0%, #2e7d32 100%);
            --header-text: white;
            --input-bg: #f9fafb;
            --input-border: #e0e0e0;
            --input-focus: #4caf50;
            --input-focus-shadow: rgba(76, 175, 80, 0.15);
            --btn-gradient: linear-gradient(90deg, #4caf50, #388e3c);
            --btn-shadow: rgba(76, 175, 80, 0.3);
            --link: #2e7d32;
            --link-hover: #1b5e20;
            --shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            --transition-timing: cubic-bezier(0.4, 0, 0.2, 1);
        }

        [data-theme="dark"] {
            --bg-gradient: linear-gradient(135deg, #1e272e 0%, #2f3640 100%);
            --card-bg: #2d3436;
            --text: #e0f2e9;
            --text-secondary: #b2bec3;
            --header-gradient: linear-gradient(135deg, #2e7d32 0%, #1b5e20 100%);
            --header-text: #f1f8e9;
            --input-bg: #34495e;
            --input-border: #4b5e6d;
            --input-focus: #66bb6a;
            --input-focus-shadow: rgba(102, 187, 106, 0.25);
            --btn-gradient: linear-gradient(90deg, #388e3c, #2e7d32);
            --btn-shadow: rgba(56, 142, 60, 0.4);
            --link: #81c784;
            --link-hover: #a5d6a7;
            --shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: var(--bg-gradient);
            color: var(--text);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            transition: background 0.4s var(--transition-timing);
            position: relative;
            overflow: hidden;
        }

        /* Subtle background pattern for eco feel */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 10% 20%, rgba(76, 175, 80, 0.05) 0%, transparent 50%),
                        radial-gradient(circle at 90% 80%, rgba(46, 125, 50, 0.05) 0%, transparent 50%);
            opacity: 0.5;
            z-index: -1;
            animation: subtle-move 20s infinite alternate ease-in-out;
        }

        [data-theme="dark"] body::before {
            background: radial-gradient(circle at 10% 20%, rgba(102, 187, 106, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 90% 80%, rgba(56, 142, 60, 0.1) 0%, transparent 50%);
        }

        @keyframes subtle-move {
            0% { transform: translate(0, 0); }
            100% { transform: translate(5px, 5px); }
        }

        .login-container {
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: var(--shadow);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
            position: relative;
            transition: all 0.4s var(--transition-timing);
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            background: var(--header-gradient);
            color: var(--header-text);
            padding: 40px 30px 30px;
            text-align: center;
            position: relative;
        }

        .logo-wrapper {
            margin-bottom: 15px;
            animation: logoPulse 2s infinite ease-in-out;
        }

        @keyframes logoPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .logo {
            width: 90px;
            height: 90px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            backdrop-filter: blur(4px);
            transition: transform 0.3s var(--transition-timing);
        }

        .logo:hover {
            transform: rotate(10deg);
        }

        .logo img {
            width: 100%;
            height: auto;
            border-radius: 40%;
        }

        h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: 1px;
        }

        .subtitle {
            font-size: 15px;
            opacity: 0.9;
            font-weight: 400;
        }

        .form-container {
            padding: 40px 35px 35px;
            position: relative;
        }

        .theme-toggle {
            position: absolute;
            top: 16px;
            right: 16px;
            background: rgba(255,255,255,0.2);
            border: none;
            border-radius: 50%;
            width: 42px;
            height: 42px;
            cursor: pointer;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s var(--transition-timing);
        }

        .theme-toggle:hover {
            background: rgba(255,255,255,0.35);
            transform: scale(1.1) rotate(15deg);
        }

        [data-theme="dark"] .theme-toggle {
            background: rgba(0,0,0,0.3);
        }

        [data-theme="dark"] .theme-toggle:hover {
            background: rgba(0,0,0,0.45);
        }

        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text);
            font-size: 14px;
            transition: color 0.3s var(--transition-timing);
        }

        .form-group:focus-within label {
            color: var(--input-focus);
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid var(--input-border);
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.25s var(--transition-timing);
            background: var(--input-bg);
            color: var(--text);
        }

        input::placeholder {
            color: var(--text-secondary);
            opacity: 0.7;
        }

        input:focus {
            outline: none;
            border-color: var(--input-focus);
            box-shadow: 0 0 0 4px var(--input-focus-shadow);
            background: var(--card-bg);
        }

        .btn-login {
            width: 100%;
            padding: 15px;
            background: var(--btn-gradient);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s var(--transition-timing);
            margin-top: 10px;
            box-shadow: 0 4px 15px var(--btn-shadow);
            position: relative;
            overflow: hidden;
        }

        /* Ripple effect on button */
        .btn-login::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 300%;
            height: 300%;
            background: rgba(255,255,255,0.3);
            transform: translate(-50%, -50%) scale(0);
            border-radius: 50%;
            transition: transform 0.6s ease-out;
        }

        .btn-login:active::before {
            transform: translate(-50%, -50%) scale(1);
            transition: transform 0s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--btn-shadow);
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: var(--text-secondary);
            transition: color 0.3s var(--transition-timing);
        }

        .register-link:hover {
            color: var(--text);
        }

        .register-link a {
            color: var(--link);
            font-weight: 600;
            text-decoration: none;
            position: relative;
        }

        .register-link a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--link);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.3s var(--transition-timing);
        }

        .register-link a:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        .register-link a:hover {
            color: var(--link-hover);
        }

        /* Decorative leaves with animation */
        .leaf-decor {
            position: absolute;
            opacity: 0.12;
            width: 120px;
            filter: brightness(0.9);
            animation: leafFloat 5s infinite ease-in-out alternate;
        }

        [data-theme="dark"] .leaf-decor {
            opacity: 0.08;
            filter: brightness(1.3);
        }

        @keyframes leafFloat {
            0% { transform: translateY(0) rotate(-35deg); }
            100% { transform: translateY(10px) rotate(-45deg); }
        }

        .leaf-top-left { top: -40px; left: -50px; transform: rotate(-35deg); animation-delay: 0s; }
        .leaf-bottom-right { bottom: -60px; right: -60px; transform: rotate(25deg); animation-delay: 1s; }

        @media (max-width: 480px) {
            .form-container { padding: 30px 25px 25px; }
            .header { padding: 35px 25px 25px; }
            .logo { width: 80px; height: 80px; }
            .logo img { width: 100%; }
            h1 { font-size: 24px; }
            .subtitle { font-size: 14px; }
        }

        /* High-resolution adjustments */
        @media (min-resolution: 2dppx) {
            .leaf-decor { width: 140px; }
        }
    </style>
</head>
<body>

    <div class="login-container">
        
        <div class="header">
            <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode">🌙</button>

            <div class="logo-wrapper">
                <div class="logo">
                    <img src="Logo.jpeg" alt="ScrapShot Logo" style="width:100%;height:auto;border-radius:40%;">
                </div>
            </div>
            
            <h1>ScrapShot</h1>
            <div class="subtitle">Reverse-Request Waste Management System</div>
        </div>

        <div class="form-container">
            <h2 style="text-align:center; margin-bottom:1.5rem; color:var(--text);">User Login</h2>

            <form method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required placeholder="yourname@example.com">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="••••••••">
                </div>

                <button type="submit" name="login" class="btn-login">Login</button>
            </form>

            <div class="register-link">
                Don't have an account? <a href="URegistration.php">Register here</a>
            </div>
        </div>

        <img src="https://img.icons8.com/?size=512&id=102546&format=png" class="leaf-decor leaf-top-left" alt="">
        <img src="https://img.icons8.com/?size=512&id=102546&format=png" class="leaf-decor leaf-bottom-right" alt="">
    </div>

    <script>
        const html = document.documentElement;
        const toggleBtn = document.getElementById('themeToggle');

        // Load saved preference or system preference
        function initTheme() {
            const saved = localStorage.getItem('theme');
            if (saved) {
                html.setAttribute('data-theme', saved);
                toggleBtn.textContent = saved === 'dark' ? '☀️' : '🌙';
            } else {
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                const theme = prefersDark ? 'dark' : 'light';
                html.setAttribute('data-theme', theme);
                toggleBtn.textContent = theme === 'dark' ? '☀️' : '🌙';
            }
        }

        // Toggle function
        function toggleTheme() {
            const current = html.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            
            html.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
            toggleBtn.textContent = next === 'dark' ? '☀️' : '🌙';
        }

        // Listen for system changes (optional but nice)
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
            if (!localStorage.getItem('theme')) {  // only if user hasn't manually chosen
                const theme = e.matches ? 'dark' : 'light';
                html.setAttribute('data-theme', theme);
                toggleBtn.textContent = theme === 'dark' ? '☀️' : '🌙';
            }
        });

        toggleBtn.addEventListener('click', toggleTheme);

        // Run on load
        initTheme();
    </script>

    <?php
    if (isset($_POST['login'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        // Plain text comparison (no hashing)
        $stmt = $conn->prepare("SELECT * FROM userreg WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Plain text password check (as requested)
            if ($password === $user['Password']) {
                $_SESSION['username'] = $user['Name'];
                $_SESSION['userid'] = $user['UserId'];

                echo "<script>
                    alert('Login Successful!');
                    window.location='dashboard1.php';
                </script>";
            } else {
                echo "<script>alert('Incorrect Password');</script>";
            }
        } else {
            echo "<script>alert('Email not registered');</script>";
        }

        $stmt->close();
    }
    $conn->close();
    ?>

</body>
</html>