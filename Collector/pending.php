<?php
session_start();
include 'db.php';

if (!isset($_SESSION['collectorid'])) {
    header("Location: CLogin.php");
    exit();
}

$cid = $_SESSION['collectorid'];

// Handle collected action
if (isset($_POST['collected'])) {
    $postid = mysqli_real_escape_string($conn, $_POST['postid']);
    mysqli_query($conn, "UPDATE post SET Status=3 WHERE PostId='$postid' AND CollectedBy='$cid'");
}

// Show pending posts (Status=2, assigned to this collector)
$pending = mysqli_query($conn, "SELECT * FROM post 
                                WHERE CollectedBy='$cid' 
                                AND Status=2 
                                ORDER BY Time DESC");
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScrapShot - Pending Garbage</title>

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

        .dashboard-wrapper { max-width: 1280px; margin: 0 auto; }

        .header {
            background: linear-gradient(135deg, var(--green), var(--green-dark));
            color: white;
            padding: 2rem 2.5rem;
            border-radius: var(--radius) var(--radius) 0 0;
            box-shadow: var(--shadow);
            position: relative;
            text-align: center;
        }

        .header h1 { font-size: 2.2rem; margin-bottom: 0.5rem;text-align: center; }
        .header p{
            text-align: center;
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
        }

        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 1.8rem;
            margin-top: 1.5rem;
        }

        .post-card {
            background: var(--card);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.35s ease;
        }

        .post-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .post-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-bottom: 4px solid var(--green);
        }

        .post-info { padding: 1.5rem; }
        .post-title { font-size: 1.3rem; margin-bottom: 0.8rem; }
        .post-meta { color: var(--text-light); font-size: 0.95rem; margin-bottom: 1rem; }

        .btn-collected {
            background: var(--green);
            color: white;
            border: none;
            padding: 0.8rem 1.6rem;
            border-radius: 10px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
        }

        .btn-collected:hover {
            background: var(--green-dark);
            transform: translateY(-2px);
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
            .posts-grid { grid-template-columns: 1fr; }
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
            <a href="pending.php" class="active"><i class="fas fa-clock"></i> Pending Garbage</a>
            <a href="profile.php"><i class="fas fa-user-circle"></i> Profile</a>
            <a href="Clogout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="content">
        <h1 style="text-align: center;">Pending Garbage</h1>
        <div class="posts-grid">
            <?php while ($row = mysqli_fetch_assoc($pending)): ?>
            <div class="post-card">
                <img src="../uploads/<?php echo htmlspecialchars($row['PImage']); ?>" alt="Post Image">

                <div class="post-info">
                    <div class="post-title"><?php echo htmlspecialchars($row['PTitle']); ?></div>
                    <div class="post-meta">
                        <strong>User ID:</strong> <?php echo htmlspecialchars($row['UserId']); ?><br>
                        <strong>Address:</strong> <?php echo htmlspecialchars($row['PAddress']); ?><br>
                        <small>Accepted: <?php echo date('d M Y • h:i A', strtotime($row['Time'])); ?></small>
                    </div>

                    <form method="POST">
                        <input type="hidden" name="postid" value="<?php echo htmlspecialchars($row['PostId']); ?>">
                        <button type="submit" name="collected" class="btn-collected">
                            <i class="fas fa-check-circle"></i> Mark as Collected
                        </button>
                    </form>
                </div>
            </div>
            <?php endwhile; ?>

            <?php if (mysqli_num_rows($pending) == 0): ?>
                <div style="text-align:center; padding: 4rem 2rem; color: var(--text-light);">
                    <i class="far fa-check-circle" style="font-size: 5rem; opacity: 0.4; margin-bottom: 1.5rem;align-items:center;"></i>
                    <p style="font-size: 1.3rem;">No pending collections right now.</p>
                    <p style="margin-top: 1rem;text-align:center;">All assigned posts have been collected or are awaiting new requests.</p>
                </div>
            <?php endif; ?>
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