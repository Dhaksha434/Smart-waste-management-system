<?php
session_start();
include 'db.php';

if (!isset($_SESSION['collectorid'])) {
    header("Location: CLogin.php");
    exit();
}

$cid = $_SESSION['collectorid'];

// Fetch collector details + join date
$collector = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT *, created_at FROM collectreg WHERE CollectorId='$cid'")
);

// Count collected garbage (Status=3)
$count = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM post WHERE CollectedBy='$cid' AND Status=3")
);

// Format join date (with fallback)
$join_date = !empty($collector['created_at'])
    ? date('F d, Y', strtotime($collector['created_at']))
    : 'Early member (pre-2025)';
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScrapShot - Collector Profile</title>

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
            --teal: #26a69a;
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
            --teal: #4db6ac;
            --shadow: 0 8px 24px rgba(0,0,0,0.4);
            --shadow-hover: 0 16px 40px rgba(0,0,0,0.55);
        }

        * { margin:0; padding:0; box-sizing:border-box; }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            padding: 20px;
        }

        .dashboard-wrapper { max-width: auto; margin: 0 auto; }

        .header {
            background: linear-gradient(135deg, var(--green), var(--green-dark));
            color: white;
            padding: 2rem 2.5rem;
            border-radius: var(--radius) var(--radius) 0 0;
            box-shadow: var(--shadow);
            position: relative;
            text-align: center;
        }

        .header h1 { font-size: 2.2rem; margin-bottom: 0.5rem; }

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
        }

        .profile-container {
            max-width: 720px;
            margin: 0 auto;
            background: var(--card);
            border-radius: var(--radius);
            padding: 3rem 2rem;
            box-shadow: var(--shadow);
            text-align: center;
        }

        .profile-avatar {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid var(--green);
            box-shadow: 0 8px 30px rgba(76,175,80,0.25);
            margin-bottom: 1.8rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .profile-avatar:hover {
            transform: scale(1.08);
            box-shadow: 0 12px 40px rgba(76,175,80,0.35);
        }

        .profile-name {
            font-size: 2.2rem;
            margin-bottom: 0.6rem;
            color: var(--text);
        }

        .profile-info p {
            font-size: 1.1rem;
            margin: 0.8rem 0;
            color: var(--text-light);
        }

        .stat-box {
            background: rgba(76,175,80,0.08);
            border: 1px solid var(--green);
            border-radius: 12px;
            padding: 1.8rem;
            margin-top: 2rem;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--green);
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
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
        }
        html, body {
        overflow-y: scroll;   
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
            <a href="profile.php" class="active"><i class="fas fa-user-circle"></i> Profile</a>
            <a href="Clogout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="content">
        <h1 style="text-align: center;">Collector Profile</h1><br>
        <div class="profile-container">
            <!-- Dynamic Avatar using UI Avatars -->
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($collector['CName']); ?>&background=random&color=fff&size=160&rounded=true&bold=true" 
                 alt="Profile of <?php echo htmlspecialchars($collector['CName']); ?>" 
                 class="profile-avatar">

            <h3 class="profile-name"><?php echo htmlspecialchars($collector['CName']); ?></h3>

            <div class="profile-info">
                <p><strong>Collector ID:</strong> <?php echo htmlspecialchars($collector['CollectorId']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($collector['CEmail']); ?></p>
                <p><strong>Type:</strong> <?php echo htmlspecialchars($collector['CType']); ?></p>
                <p><strong>Joined on:</strong> <?php echo $join_date; ?></p>
            </div>

            <div class="stat-box">
                <i class="fas fa-recycle"></i> 
                Garbage Collected: <?php echo $count; ?>
            </div>
        </div>
    </div>

    <img src="https://img.icons8.com/?size=512&id=102546&format=png" class="leaf-decor leaf-top-left" alt="">
    <img src="https://img.icons8.com/?size=512&id=102546&format=png" class="leaf-decor leaf-bottom-right" alt="">
</div>

<script>
// Theme toggle (same as dashboard1.php)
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