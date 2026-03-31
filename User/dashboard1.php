<?php
session_start();
include 'db.php';

if (!isset($_SESSION['userid'])) {
    header("Location: Login.php");
    exit();
}

$userid = $_SESSION['userid'];
// Fetch user's real name from database
$name_query = mysqli_query($conn, "SELECT Name FROM userreg WHERE UserId = '$userid' LIMIT 1");
$user_data = mysqli_fetch_assoc($name_query);
$name = $user_data ? $user_data['Name'] : $userid;  // fallback to UserId if name is missing

// Generate unique Post ID
function generatePostId($conn) {
    do {
        $random = rand(100000, 999999);
        $postid = "Pst" . $random;
        $check = mysqli_query($conn, "SELECT PostId FROM post WHERE PostId='$postid'");
    } while (mysqli_num_rows($check) > 0);
    return $postid;
}

// Handle post upload
if (isset($_POST['submit'])) {
    $postid = generatePostId($conn);

    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $address     = mysqli_real_escape_string($conn, $_POST['address']);

    $imageName    = $_FILES['image']['name'];
    $tmp          = $_FILES['image']['tmp_name'];
    $newImageName = time() . "_" . basename($imageName);

    $upload_dir = "../uploads/";
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    if (move_uploaded_file($tmp, $upload_dir . $newImageName)) {
        $insert = "INSERT INTO post 
                   (PostId, PImage, PTitle, PDiscription, PAddress, UserId, Status, CollectedBy)
                   VALUES
                   ('$postid', '$newImageName', '$title', '$description', '$address', '$userid', 0, 'Not Assigned')";

        if (mysqli_query($conn, $insert)) {
            echo "<script>
                alert('Post Uploaded Successfully!');
                window.location='dashboard1.php?page=posts&type=pending';
            </script>";
        } else {
            echo "<script>alert('Database error: " . addslashes(mysqli_error($conn)) . "');</script>";
        }
    } else {
        echo "<script>alert('Failed to upload image. Check folder permissions.');</script>";
    }
}

// Page navigation
$page = isset($_GET['page']) ? $_GET['page'] : 'upload';
$type = isset($_GET['type']) ? $_GET['type'] : 'pending';
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScrapShot - Dashboard</title>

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
            --yellow: #ffb300;
            --orange: #f57c00;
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
            --yellow: #ffca28;
            --orange: #ff8a65;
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
            line-height: 1.6;
        }

        .dashboard-wrapper { max-width: auto; margin: 0 auto; }

        .header {
            background: linear-gradient(135deg, #4caf50, #2e7d32);
            color: white;
            padding: 2rem 2.5rem;
            border-radius: var(--radius) var(--radius) 0 0;
            box-shadow: var(--shadow);
            position: relative;
        }
        

        .header #name { font-size: 2.1rem; 
        margin-bottom: 0.5rem;
        float: right 10%; 
        padding:15px;
        margin-left: 75%;
    }
        
        .nav {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1.2rem;
            justify-content: center;
            
        }

        .nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 0.65rem 1.4rem;
            border-radius: 50px;
            background: rgba(1, 27, 0, 0.47);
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

        h2.section-title {
            font-size: 1.8rem;
            margin-bottom: 1.8rem;
            color: var(--text);
            position: relative;
            display: inline-block;
        }

        h2.section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60%;
            height: 4px;
            background: var(--green);
            border-radius: 4px;
        }

        /* ──────────────────────────────────────
           PROFILE PAGE STYLES
        ────────────────────────────────────── */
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
            margin-bottom: 1.6rem;
            transition: transform 0.3s ease;
        }

        .profile-avatar:hover {
            transform: scale(1.08);
        }

        .profile-name {
            font-size: 2.2rem;
            margin-bottom: 0.6rem;
            color: var(--text);
        }

        .profile-join {
            color: var(--text-light);
            font-size: 1.1rem;
            margin-bottom: 2.5rem;
        }

        .profile-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .stat-card {
            background: rgba(76,175,80,0.06);
            border: 1px solid var(--green);
            border-radius: 12px;
            padding: 1.6rem;
            transition: all 0.3s ease;
        }

        [data-theme="dark"] .stat-card {
            background: rgba(102,187,106,0.12);
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 32px rgba(76,175,80,0.2);
        }

        .stat-number {
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--green);
            margin-bottom: 0.4rem;
        }

        .stat-label {
            color: var(--text-light);
            font-size: 1rem;
        }

        .btn-edit {
            margin-top: 2.5rem;
            background: linear-gradient(90deg, var(--green), var(--green-dark));
            color: white;
            border: none;
            padding: 1rem 2.2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(76,175,80,0.3);
        }

        .btn-edit:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(76,175,80,0.45);
        }

        /* Existing form & card styles remain unchanged */
        .upload-form { max-width: 680px; margin: 0 auto; }
        .form-group { margin-bottom: 1.8rem; }
        .form-group label { display: block; margin-bottom: 0.6rem; font-weight: 500; }
        .form-group input, .form-group textarea {
            width: 100%; padding: 0.9rem 1.2rem; border: 2px solid #e0e0e0;
            border-radius: 12px; font-size: 1rem; transition: all 0.25s ease;
            background: #fafafa;
        }
        [data-theme="dark"] .form-group input, [data-theme="dark"] .form-group textarea {
            background: #37474f; border-color: #546e7a; color: white;
        }
        .form-group input:focus, .form-group textarea:focus {
            border-color: var(--green); box-shadow: 0 0 0 4px rgba(76,175,80,0.15);
        }
        textarea { min-height: 110px; resize: vertical; }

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
        .status-badge {
            display: inline-block;
            padding: 0.5rem 1.1rem;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            margin: 1rem 0;
        }
        .status-0 { background: var(--yellow); color: #333; }
        .status-1 { background: var(--orange); color: white; }
        .status-2 { background: var(--green); color: white; }
        .status-3 { background: var(--teal); color: white; }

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

        @media (max-width: 768px) {
            .header { padding: 1.8rem; }
            .nav { justify-content: center; gap: 0.8rem; }
            .content { padding: 1.8rem; }
            .posts-grid { grid-template-columns: 1fr; }
            .profile-stats { gap: 1rem; }
        }
    </style>
</head>
<body>

<div class="dashboard-wrapper">

    <div class="header" style="background: linear-gradient(135deg, #4caf50, #2e7d32); color: white; padding: 1.5rem 2rem; box-shadow: 0 4px 12px rgba(0,0,0,0.15); position: relative; text-align: center;position: sticky; top: 0; z-index: 1000;">
    
    <!-- Theme Toggle – Top Right -->
    <button class="theme-toggle" id="themeToggle" style="position: absolute; top: 1rem; right: 1.5rem; background: rgba(255,255,255,0.25); border: none; border-radius: 50%; width: 48px; height: 48px; cursor: pointer; font-size: 1.4rem; color: white; transition: all 0.3s; z-index: 10;">🌙</button>

    <!-- Logo + Title + Subtitle (centered vertically) -->
    <div style="display: flex; flex-direction: column; align-items: center; gap: 0.6rem;">
        <!-- Logo -->
        <img id="logo" src="Logo.jpeg" alt="ScrapShot Logo" 
             style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; 
                    border: 3px solid rgba(255,255,255,0.4); 
                    box-shadow: 0 6px 20px rgba(0,0,0,0.2);">

        <!-- Title -->
        <h1 style="margin: 0; font-size: 40px; font-weight: 800; letter-spacing: 2px; text-shadow: 0 2px 8px rgba(0,0,0,0.3);">
            SCRAPSHOT
        </h1>
        <p style="margin: 0; font-size: 20px; opacity: 0.95; font-weight: 400; letter-spacing: 0.5px;">
            A Reverse-Request Waste Management System
        </p>
    </div>
    <br>
        <div class="nav">
            <a href="?page=upload" class="<?php echo $page==='upload'?'active':''; ?>">
                <i class="fas fa-cloud-upload-alt"></i> Upload Waste
            </a>
            <a href="?page=posts&type=pending" class="<?php echo $page==='posts' && $type==='pending'?'active':''; ?>">
                <i class="fas fa-clock"></i> Pending Posts
            </a>
            <a href="?page=posts&type=collected" class="<?php echo $page==='posts' && $type==='collected'?'active':''; ?>">
                <i class="fas fa-check-circle"></i> Collected
            </a>
            <a href="?page=profile" class="<?php echo $page==='profile'?'active':''; ?>">
                <i class="fas fa-user-circle"></i> Profile
            </a>
            <a href="logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a><br><h1 id="name" style="float: left 20%;">Welcome, <?php echo htmlspecialchars($name); ?></h1>
            
        </div>
    </div>
    </div>

    <div class="content">

        <?php if ($page === 'upload'): ?>

            <h2 class="section-title">Upload New Waste Post</h2>

            <form method="POST" enctype="multipart/form-data" class="upload-form">
                <div class="form-group">
                    <label for="image">Waste Photo</label>
                    <input type="file" name="image" id="image" required accept="image/*">
                </div>
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" name="title" id="title" maxlength="500" required placeholder="e.g. Old iron pipes">
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" required placeholder="Any details about type, quantity, condition..."></textarea>
                </div>
                <div class="form-group">
                    <label for="address">Pickup Address</label>
                    <input type="text" name="address" id="address" maxlength="500" required placeholder="House no, street, area, Mangaluru">
                </div>
                <button type="submit" name="submit" class="btn-primary" style="margin-top: 2.5rem; background: linear-gradient(90deg, var(--green), var(--green-dark)); color: white; border: none; padding: 1rem 2.2rem; font-size: 1.1rem; font-weight: 600; border-radius: 12px; cursor: pointer;">
                    <i class="fas fa-paper-plane"></i> Submit Post
                </button>
            </form>

        <?php elseif ($page === 'posts'):

            $status_filter = ($type === 'collected') ? "Status = 3" : "Status IN (0,1,2)";
            $result = mysqli_query($conn, "SELECT * FROM post WHERE UserId='$userid' AND $status_filter ORDER BY Time DESC");

            $title = ($type === 'collected') ? 'Collected Posts' : 'Pending / Active Posts';

        ?>

            <h2 class="section-title"><?php echo $title; ?></h2>

            <?php if (mysqli_num_rows($result) > 0): ?>
                <div class="posts-grid">
                    <?php while ($row = mysqli_fetch_assoc($result)): 
                        $status_class = "status-{$row['Status']}";
                        $status_text = match((int)$row['Status']) {
                            0 => "Waiting for collector",
                            1 => "Collector requested",
                            2 => "Accepted – ready for collection",
                            3 => "Collected",
                            default => "Unknown"
                        };
                    ?>
                    <div class="post-card">
                        <img src="../uploads/<?php echo $row['Pimage']; ?>" alt="Waste item">
                        <div class="post-info">
                            <div class="post-title"><?php echo htmlspecialchars($row['PTitle']); ?></div>
                            <div class="post-meta">
                                <strong>ID:</strong> <?php echo htmlspecialchars($row['PostId']); ?><br>
                                <strong>Location:</strong> <?php echo htmlspecialchars($row['PAddress']); ?><br>
                                <small>Posted: <?php echo date('d M Y • h:i A', strtotime($row['Time'])); ?></small>
                            </div>
                            <div class="status-badge <?php echo $status_class; ?>">
                                <?php echo $status_text; ?>
                            </div>
                            <?php if ($row['Status'] == 1): ?>
                            <div class="action-btn">
                                <form method="POST" action="update_status.php">
                                    <input type="hidden" name="postid" value="<?php echo htmlspecialchars($row['PostId']); ?>">
                                    <button type="submit" name="accept" class="btn-accept" style="margin-top: 2.5rem; background: linear-gradient(90deg, var(--green), var(--green-dark)); color: white; border: none; padding: 1rem 2.2rem; font-size: 1.1rem; font-weight: 600; border-radius: 12px; cursor: pointer;">
                                        <i class="fas fa-check"></i> Accept Request
                                    </button>
                                </form>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div style="text-align:center; padding: 3rem; color: var(--text-light);">
                    <i class="far fa-folder-open" style="font-size: 4rem; opacity: 0.4; margin-bottom: 1rem;"></i>
                    <p>No posts found in this category.</p>
                    <a href="?page=upload" style="color:var(--green); font-weight:500;">Upload your first post →</a>
                </div>
            <?php endif; ?>

        <?php elseif ($page === 'profile'): ?>

    <h2 class="section-title">My Profile</h2>

    <div class="profile-container" style="max-width: 720px; margin: 0 auto; background: var(--card); border-radius: var(--radius); padding: 3rem 2rem; box-shadow: var(--shadow); text-align: center;">

        <!-- Dynamic Profile Picture using UI Avatars API -->
        <div style="margin-bottom: 1.8rem; position: relative;">
            <?php
            // Display name for avatar (UserId or first letter)
            $display_name = $name; // e.g. "S473015" → shows "S"

            // UI Avatars API URL with random background
            $avatar_url = "https://ui-avatars.com/api/?name=" . urlencode($display_name) .
                          "&background=random&color=fff&size=160&rounded=true&bold=true";
            ?>
            <img src="<?php echo $avatar_url; ?>" 
                 alt="Profile picture of <?php echo htmlspecialchars($name); ?>" 
                 class="profile-avatar"
                 style="width: 160px; height: 160px; border-radius: 50%; object-fit: cover; 
                        border: 6px solid var(--green); 
                        box-shadow: 0 8px 30px rgba(76,175,80,0.25); 
                        transition: transform 0.3s ease, box-shadow 0.3s ease;">
        </div>

        <!-- User ID / Name -->
        <h3 class="profile-name" style="font-size: 2.2rem; margin: 0.6rem 0; color: var(--text);">
            <?php echo htmlspecialchars($name); ?>
        </h3>

        <!-- Join Date -->
        <?php
        $join_query = mysqli_query($conn, "SELECT created_at FROM userreg WHERE UserId = '$userid' LIMIT 1");
        $join_data  = mysqli_fetch_assoc($join_query);

        $join_date = $join_data && !empty($join_data['created_at'])
            ? date('F d, Y', strtotime($join_data['created_at']))
            : 'Early member (pre-2025)';
        ?>

        <p class="profile-join" style="color: var(--text-light); font-size: 1.1rem; margin-bottom: 2.5rem;">
            Joined ScrapShot on <strong><?php echo $join_date; ?></strong>
        </p>

        <!-- Stats Cards -->
        <?php
        $total     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM post WHERE UserId = '$userid'"))['cnt'] ?? 0;
        $pending   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM post WHERE UserId = '$userid' AND Status IN (0,1,2)"))['cnt'] ?? 0;
        $collected = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM post WHERE UserId = '$userid' AND Status = 3"))['cnt'] ?? 0;
        ?>

        <div class="profile-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.5rem; margin: 2rem 0;">
            <div class="stat-card" style="background: rgba(76,175,80,0.06); border: 1px solid var(--green); border-radius: 12px; padding: 1.6rem; transition: all 0.3s;">
                <div class="stat-number" style="font-size: 2.8rem; font-weight: 700; color: var(--green);"><?php echo $total; ?></div>
                <div class="stat-label" style="color: var(--text-light);">Total Posts</div>
            </div>
            <div class="stat-card" style="background: rgba(255,179,0,0.06); border: 1px solid var(--yellow); border-radius: 12px; padding: 1.6rem; transition: all 0.3s;">
                <div class="stat-number" style="font-size: 2.8rem; font-weight: 700; color: var(--yellow);"><?php echo $pending; ?></div>
                <div class="stat-label" style="color: var(--text-light);">Pending / Active</div>
            </div>
            <div class="stat-card" style="background: rgba(38,166,154,0.06); border: 1px solid var(--teal); border-radius: 12px; padding: 1.6rem; transition: all 0.3s;">
                <div class="stat-number" style="font-size: 2.8rem; font-weight: 700; color: var(--teal);"><?php echo $collected; ?></div>
                <div class="stat-label" style="color: var(--text-light);">Collected</div>
            </div>
        </div>

       
        

    </div>

<?php endif; ?>


    </div>

</div>

<script>
// Theme toggle (unchanged)
const html = document.documentElement;
const toggle = document.getElementById('themeToggle');

function initTheme() {
    let theme = localStorage.getItem('theme') || 
                (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    html.setAttribute('data-theme', theme);
    toggle.textContent = theme === 'dark' ? '☀️' : '🌙';
}

toggle.addEventListener('click', () => {
    let current = html.getAttribute('data-theme');
    let next = current === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-theme', next);
    localStorage.setItem('theme', next);
    toggle.textContent = next === 'dark' ? '☀️' : '🌙';
});

initTheme();
</script>

</body>
</html>