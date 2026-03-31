<?php
session_start();
include 'db.php';

if (!isset($_SESSION['collectorid'])) {
    header("Location: CLogin.php");
    exit();
}

$collectorid   = $_SESSION['collectorid'];
$collectorname = $_SESSION['collectorname'] ?? 'Collector';
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScrapShot - Collector Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --bg: linear-gradient(135deg, #e8f5e9, #dcedc8);
            --card: #ffffff;
            --text: #1b5e20;
            --text-light: #4a7043;
            --green: #4caf50;
            --green-dark: #388e3c;
            --shadow: 0 8px 24px rgba(0,0,0,0.08);
            --shadow-hover: 0 16px 40px rgba(0,0,0,0.14);
            --radius: 16px;
        }

        [data-theme="dark"] {
            --bg: linear-gradient(135deg, #1e272e, #2f3640);
            --card: #2d3436;
            --text: #e0f2e9;
            --text-light: #b2bec3;
            --green: #66bb6a;
            --green-dark: #4caf50;
            --shadow: 0 8px 24px rgba(0,0,0,0.4);
            --shadow-hover: 0 16px 40px rgba(0,0,0,0.55);
        }

        * { margin:0; padding:0; box-sizing:border-box; }
        body , html{
            overflow-y: scroll;
            overflow-x: hidden;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            padding: 20px;
            line-height: 1.6;
        }

        .dashboard-wrapper { max-width:auto; margin: 0 auto; }

        .header {
            background: linear-gradient(135deg, var(--green), var(--green-dark));
            color: white;
            padding: 2rem 2.5rem;
            border-radius: var(--radius) var(--radius) 0 0;
            box-shadow: var(--shadow);
            position: relative;
            text-align: center;
        }

        .header h1 {
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
        font-size: 2.1rem; 
        margin-bottom: 0.5rem;
        float: right 10%; 
        padding:15px;
        margin-left: 75%;
    }
        

        .nav {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.2rem;
            margin-top: 1.2rem;
        }

        .nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 0.7rem 1.5rem;
            border-radius: 50px;
            background: rgba(255,255,255,0.18);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav a:hover, .nav a.active {
            background: rgba(255,255,255,0.35);
            transform: translateY(-2px);
        }

        .content {
            background: var(--card);
            border-radius: 0 0 var(--radius) var(--radius);
            padding: 2.5rem;
            box-shadow: var(--shadow);
            min-height: 60vh;
        }

        .welcome {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .welcome h2 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: var(--text);
        }

        .welcome p {
            color: var(--text-light);
            font-size: 1.1rem;
        }

        .quick-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .stat-card {
            background: rgba(76,175,80,0.06);
            border: 1px solid var(--green);
            border-radius: 12px;
            padding: 1.8rem;
            text-align: center;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 32px rgba(76,175,80,0.2);
        }

        .stat-number {
            font-size: 2.6rem;
            font-weight: 700;
            color: var(--green);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--text-light);
            font-size: 1rem;
        }

        .theme-toggle {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            background: rgba(255,255,255,0.25);
            border: none;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            font-size: 1.4rem;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
        }

        .theme-toggle:hover {
            background: rgba(255,255,255,0.4);
            transform: scale(1.1);
        }

        .leaf-decor {
            position: absolute;
            opacity: 0.12;
            width: 140px;
            animation: leafFloat 6s infinite ease-in-out alternate;
        }

        @keyframes leafFloat {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(15px) rotate(10deg); }
            100% { transform: translateY(0) rotate(-10deg); }
        }

        .leaf-top-left { top: -50px; left: -60px; animation-delay: 0s; }
        .leaf-bottom-right { bottom: -70px; right: -70px; animation-delay: 1.5s; }

        @media (max-width: 768px) {
            .header { padding: 1.8rem; }
            .nav { gap: 0.8rem; }
            .content { padding: 1.8rem; }
            .quick-stats { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="dashboard-wrapper">

    <div class="header">
        <img src="Logo.jpeg" style="width: 100px;height:100px;float:left 20%;border-radius:50%;" >
        <button class="theme-toggle" id="themeToggle">🌙</button>
        <h1>SCRAPSHOT</h1>
        <P>A Reverse-Request Waste Management System</P><br><br>

        <div class="nav">
            <a href="notifications.php"><i class="fas fa-bell"></i> New Posts</a>
            <a href="pending.php"><i class="fas fa-clock"></i> Pending Garbage</a>
            <a href="profile.php"><i class="fas fa-user-circle"></i> Profile</a>
            <a href="Clogout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="content">
         <h1>Collector Dashboard</h1>
        <div class="welcome">
            <h2>Welcome, <?php echo htmlspecialchars($collectorname); ?>!</h2>
            <p>Manage your waste collection tasks from here.</p>
        </div>

        <!-- Quick Stats (you can replace numbers with real queries later) -->
        <div class="quick-stats">
            <div class="stat-card">
                <div class="stat-number">12</div>
                <div class="stat-label">New Requests</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">5</div>
                <div class="stat-label">Pending Collections</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">38</div>
                <div class="stat-label">Total Collected</div>
            </div>
        </div>

        <p style="text-align: center; color: var(--text-light); margin-top: 2rem;">
            Select an option from the navigation menu to get started.
        </p>
    </div>

    <img src="https://img.icons8.com/?size=512&id=102546&format=png" class="leaf-decor leaf-top-left" alt="">
    <img src="https://img.icons8.com/?size=512&id=102546&format=png" class="leaf-decor leaf-bottom-right" alt="">

</div>

<script>
// Theme toggle
const html = document.documentElement;
const toggle = document.getElementById('themeToggle');

function applyTheme(theme) {
    html.setAttribute('data-theme', theme);
    toggle.textContent = theme === 'dark' ? '☀️' : '🌙';
}

function initTheme() {
    let theme = localStorage.getItem('theme');
    if (!theme) {
        theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }
    applyTheme(theme);
}

toggle.addEventListener('click', () => {
    const current = html.getAttribute('data-theme') || 'light';
    const next = current === 'dark' ? 'light' : 'dark';
    applyTheme(next);
    localStorage.setItem('theme', next);
});

initTheme();
</script>

</body>
</html>