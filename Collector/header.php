<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .site-header {
    background: linear-gradient(135deg, var(--green), var(--green-dark));
    color: white;
    padding: 1.2rem 2rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.header-container {
    max-width: 1280px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.logo-title {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.logo-circle {
    width: 70px;
    height: 70px;
    background: rgba(255,255,255,0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 2px solid rgba(255,255,255,0.3);
    transition: transform 0.3s ease;
}

.logo-circle:hover {
    transform: scale(1.08);
}

.logo-img {
    width: 55px;
    height: auto;
}

.title-group {
    display: flex;
    flex-direction: column;
}

.project-title {
    margin: 0;
    font-size: 2.1rem;
    font-weight: 700;
    letter-spacing: 1px;
    text-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.project-subtitle {
    margin: 0;
    font-size: 0.95rem;
    opacity: 0.9;
    font-weight: 400;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    font-size: 1rem;
}

.logout-link {
    color: white;
    text-decoration: none;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s;
}

.logout-link:hover {
    color: #ffecb3;
    transform: translateY(-1px);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .header-container {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .user-info {
        justify-content: center;
    }
    
    .project-title {
        font-size: 1.8rem;
    }
}
    </style>
</head>
<body>
    <!-- SCRAPSHOT Header (add to every page) -->
<header class="site-header">
    <div class="header-container">
        <!-- Logo + Title -->
        <div class="logo-title">
            <div class="logo-circle">
                <img src="logo.png" alt="ScrapShot Logo" class="logo-img">
            </div>
            <div class="title-group">
                <h1 class="project-title">SCRAPSHOT</h1>
                <p class="project-subtitle">A Reverse Request Waste Management System</p>
            </div>
        </div>

        <!-- Optional: Quick user info / logout (for logged-in pages) -->
        <?php if (isset($_SESSION['userid']) || isset($_SESSION['collectorid'])): ?>
        <div class="user-info">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? $_SESSION['collectorname'] ?? 'User'); ?></span>
            <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
        <?php endif; ?>
    </div>
</header>
</body>
</html>


