<?php
session_start();
include 'db.php';

function generateCollectorId($conn) {
    do {
        $random = rand(100000, 999999);
        $cid = "Col" . $random;
        $check = mysqli_query($conn, "SELECT CollectorId FROM collectreg WHERE CollectorId='$cid'");
    } while (mysqli_num_rows($check) > 0);
    return $cid;
}

if (isset($_POST['register'])) {
    $cid = generateCollectorId($conn);

    $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $cpass = $_POST['confirm_password'] ?? '';
    $type = mysqli_real_escape_string($conn, $_POST['type'] ?? '');

    if (empty($name) || empty($email) || empty($pass) || empty($type)) {
        echo "<script>alert('All fields are required');</script>";
    } elseif ($pass !== $cpass) {
        echo "<script>alert('Passwords do not match');</script>";
    } else {
        // Important: In production use password_hash()!
        // For now keeping plain text as per your original code
        $insert = "INSERT INTO collectreg 
                   (CollectorId, CName, CEmail, CPassword, CType)
                   VALUES
                   ('$cid', '$name', '$email', '$pass', '$type')";

        if (mysqli_query($conn, $insert)) {
            echo "<script>
                    alert('Registration Successful! Your Collector ID is: $cid');
                    window.location='CLogin.php';
                  </script>";
        } else {
            echo "<script>alert('Error: " . addslashes(mysqli_error($conn)) . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScrapShot - Collector Registration</title>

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
        }html, body {
        overflow-y: scroll;   /* vertical scrollbar always shown */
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

        .register-container {
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: var(--shadow);
            overflow: hidden;
            width: 100%;
            max-width: 460px;
            position: relative;
            transition: all 0.4s var(--transition-timing);
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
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

        .logo-wrapper {
            margin-bottom: 15px;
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
        }

        .logo img {
            width: 100px;
            height: 105px;
            border-radius: 40%;
        }

        h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 15px;
            opacity: 0.9;
        }

        .form-container {
            padding: 40px 35px 35px;
        }
        /* Minimal attractive radio buttons */
input[type="radio"] {
    width: 18px;
    height: 18px;
    accent-color: var(--green);           /* green when selected */
    cursor: pointer;
    margin-right: 10px;
}

input[type="radio"]:hover {
    box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.15);  /* subtle green glow on hover */
}

input[type="radio"]:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.3);   /* focus ring */
}

/* Dark mode fix */
[data-theme="dark"] input[type="radio"] {
    accent-color: var(--green);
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

        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text);
            font-size: 14px;
        }

        input[type="text"],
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

        input:focus {
            outline: none;
            border-color: var(--input-focus);
            box-shadow: 0 0 0 4px var(--input-focus-shadow);
            background: var(--card-bg);
        }

        .radio-group {
            display: flex;
            gap: 2rem;
            margin-top: 0.5rem;
        }

        .radio-group label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .btn-register {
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
            box-shadow: 0 4px 15px var(--btn-shadow);
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--btn-shadow);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: var(--text-secondary);
        }

        .login-link a {
            color: var(--link);
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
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

        @media (max-width: 480px) {
            .form-container { padding: 30px 25px 25px; }
            .header { padding: 35px 25px 25px; }
        }
    </style>
</head>
<body>
   
    <div class="register-container">
        
        <div class="header">
            <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode">🌙</button>

            <div class="logo-wrapper">
                <div class="logo">
                    <img src="Logo.jpeg" alt="ScrapShot Logo">
                </div>
            </div>
            
            <h1>ScrapShot</h1>
            <div class="subtitle">Reverse-Request Waste Management System</div>
        </div>

        <div class="form-container">
            <h2 style="text-align:center; margin-bottom:1.5rem; color:var(--text);">Collector Registration</h2>

            <form method="POST">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required placeholder="Your full name">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required placeholder="collector@example.com">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="••••••••">
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required placeholder="••••••••">
                </div>

                <div class="form-group">
    <label>Collector Type</label>
    <div class="radio-group" style="display: flex; gap: 2rem; margin-top: 0.8rem;">
        <label style="display: flex; align-items: center; cursor: pointer;">
            <input type="radio" name="type" value="Urban" required style="margin-right: 8px; accent-color: #4caf50;">
            Urban
        </label>
        <label style="display: flex; align-items: center; cursor: pointer;">
            <input type="radio" name="type" value="Rural" style="margin-right: 8px; accent-color: #4caf50;">
            Rural
        </label>
    </div>
</div>

                <button type="submit" name="register" class="btn-register">Register</button>
            </form>

            <div class="login-link">
                Already have an account? <a href="CLogin.php">Login here</a>
            </div>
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

        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
            if (!localStorage.getItem('theme')) {
                const theme = e.matches ? 'dark' : 'light';
                html.setAttribute('data-theme', theme);
                toggleBtn.textContent = theme === 'dark' ? '☀️' : '🌙';
            }
        });

        toggleBtn.addEventListener('click', toggleTheme);
        initTheme();
    </script>

</body>
</html>