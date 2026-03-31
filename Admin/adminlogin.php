<?php
session_start();
include 'db.php';

// If already logged in as admin, redirect to dashboard
if (isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$error = '';

if (isset($_POST['admin_login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // For demo: hardcoded admin credentials (CHANGE THIS IN REAL PROJECT!)
    // In production: use a proper admin table with hashed passwords
    $admin_username = 'admin';       // ← CHANGE THIS
    $admin_password = 'admin123';    // ← CHANGE THIS (and use hashing!)

    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;

        echo "<script>
            alert('Admin Login Successful!');
            window.location='admin_dashboard.php';
        </script>";
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScrapShot - Admin Login</title>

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
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: radial-gradient(circle at 10% 20%, rgba(76,175,80,0.05) 0%, transparent 50%),
                        radial-gradient(circle at 90% 80%, rgba(46,125,50,0.05) 0%, transparent 50%);
            opacity: 0.5;
            z-index: -1;
        }

        [data-theme="dark"] body::before {
            background: radial-gradient(circle at 10% 20%, rgba(102,187,106,0.1) 0%, transparent 50%),
                        radial-gradient(circle at 90% 80%, rgba(56,142,60,0.1) 0%, transparent 50%);
        }

        .admin-login-container {
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        @keyframes fadeInUp {
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            background: var(--header-gradient);
            color: var(--header-text);
            padding: 40px 30px 30px;
            text-align: center;
            position: relative;
        }

        .logo {
            width: 90px;
            height: 90px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 40px;
        }

        h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-container {
            padding: 40px 35px 35px;
        }

        .theme-toggle {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255,255,255,0.25);
            border: none;
            border-radius: 50%;
            width: 44px;
            height: 44px;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .theme-toggle:hover {
            background: rgba(255,255,255,0.4);
            transform: scale(1.1);
        }

        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text);
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid var(--input-border);
            border-radius: 10px;
            font-size: 15px;
            background: var(--input-bg);
            color: var(--text);
            transition: all 0.25s;
        }

        input:focus {
            border-color: var(--input-focus);
            box-shadow: 0 0 0 4px var(--input-focus-shadow);
            outline: none;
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
            transition: all 0.3s;
            box-shadow: 0 4px 15px var(--btn-shadow);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--btn-shadow);
        }

        .error-message {
            color: #e53935;
            text-align: center;
            margin: 1rem 0;
            font-weight: 500;
        }

        .leaf-decor {
            position: absolute;
            opacity: 0.12;
            width: 120px;
            animation: leafFloat 5s infinite ease-in-out alternate;
        }

        @keyframes leafFloat {
            0% { transform: translateY(0) rotate(-35deg); }
            100% { transform: translateY(10px) rotate(-45deg); }
        }

        .leaf-top-left { top: -40px; left: -50px; }
        .leaf-bottom-right { bottom: -60px; right: -60px; animation-delay: 1s; }
    </style>
</head>
<body>

    <div class="admin-login-container">
        
        <div class="header">
            <button class="theme-toggle" id="themeToggle">🌙</button>

            <div class="logo">♻️</div>
            <h1>Admin Login</h1>
        </div>

        <div class="form-container">
            <?php if ($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required placeholder="admin">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="••••••••">
                </div>

                <button type="submit" name="admin_login" class="btn-login">Login as Admin</button>
            </form>
        </div>

        <img src="https://img.icons8.com/?size=512&id=102546&format=png" class="leaf-decor leaf-top-left" alt="">
        <img src="https://img.icons8.com/?size=512&id=102546&format=png" class="leaf-decor leaf-bottom-right" alt="">
    </div>

    <script>
        const html = document.documentElement;
        const toggleBtn = document.getElementById('themeToggle');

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

        function toggleTheme() {
            const current = html.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
            toggleBtn.textContent = next === 'dark' ? '☀️' : '🌙';
        }

        toggleBtn.addEventListener('click', toggleTheme);
        initTheme();
    </script>

</body>
</html>