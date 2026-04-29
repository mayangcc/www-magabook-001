<?php
session_start();
require_once '../model/database.php';
require_once '../model/magabookModel.php';

$database = new Database();
$db = $database->connect();

$mangaModel = new Manga($db);

$notifications = [];
if (isset($_SESSION['user_id'])) {
    $notifications = $mangaModel->getUserNotifications($_SESSION['user_id']);
}

$hasNotifications = false;
if (isset($_SESSION['user_id'])) {
    $hasNotifications = $mangaModel->hasUnreadNotifications($_SESSION['user_id']);
}

// FETCH DATA
$latestManga = $mangaModel->getLatestManga();
$mangaList = $mangaModel->getMangaList();
$hottestManga = $mangaModel->getHottestManga();
?>

<!DOCTYPE html>
<html lang="en">
<hasNotifications>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Magabook</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Concert+One&family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="index.css">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="../scripts/service.js"></script>
</head>
<body>

<!-- 🌸 NAVBAR -->
<div class="navbar">
    <div class="logo">
        <img src="../assets/chopper.png" alt="chopper-logo" class="chopper-logo" onclick="redirectfunc(1)">
        <h1 class="website-title" onclick="redirectfunc(1)">Ma(n)gabook</h1>
    </div>
    <div class="nav-links">
        <a>Latest</a>
        <a>Popular</a>
        <a>Genres</a>
        <a>Manga List</a>
        <a>About Us</a>
    </div>

    <div class="nav-right">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search...">
            <i class="fa fa-search" onclick="searchFunc()"></i>
        </div>

        <div class="notification" onclick="toggleNotifDropdown()">
            <i class="fa-solid fa-bell"></i>

            <?php if ($hasNotifications): ?>
                <span class="notification-dot"></span>
            <?php endif; ?>

            <!-- 🔽 DROPDOWN -->
            <div class="notif-dropdown" id="notifDropdown">

                <?php if (!empty($notifications)): ?>
                    <?php foreach ($notifications as $notif): ?>
                        <div class="notif-item <?php echo $notif['is_read'] === 'N' ? 'unread' : ''; ?>">
                            <strong><?php echo $notif['notifications_title']; ?></strong>
                            <p><?php echo $notif['notifications_message']; ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-notif">No notifications</p>
                <?php endif; ?>

            </div>
        </div>

            <div class="profile" onclick="toggleDropdown()">
                <i class="fa-solid fa-circle-user"></i>

                <div class="dropdown-menu" id="dropdownMenu">
                    <div id="dropdownContent">

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="#">Profile</a>
                        <a href="#">Settings</a>
                        <a href="#" onclick="logoutFunc(); return false;">Logout</a>

                    <?php else: ?>
                        <a class="login-btn">Log In</a>
                        <a class="register-btn">Register</a>
                    <?php endif; ?>

                    </div>
                </div>
            </div>
    </div>
</div>

<!-- 🌸 MAIN -->
<div class="container">

    <!-- LEFT CONTENT -->
    <div class="main-content">

        <div class="featured">
            <?php if (!empty($mangaList)): 
                $latest = $mangaList[0]; // Use the very first item for Featured
            ?>
            <div class="featured-left">
                <span class="badge">
                    <i class="fa fa-clock"></i> Latest 24 hours
                </span>

                <h2><?php echo $latest['manga_titles']; ?></h2>
                <p><?php echo $latest['manga_authors']; ?></p>

                <div class="featured-meta">
                    <span>#001, #002</span>
                    <span>60.6K</span>
                </div>
            </div>

            <div class="featured-right">
                <img src="../uploads/<?php echo $latest['manga_cover_image']; ?>">
            </div>
            <?php endif; ?>
        </div>

        <div class="card-grid">
            <?php 
            // array_slice($mangaList, 1) starts the loop from the SECOND item
            $gridManga = array_slice($mangaList, 1); 
            foreach ($gridManga as $manga): 
            ?>
                <div class="card-container">
                    <div class="card"> 
                        <span class="card-badge"><i class="fa fa-clock"></i> Latest 24 Hours</span>
                        <img src="../uploads/<?php echo $manga['manga_cover_image']; ?>" alt="Cover">
                        
                        <div class="card-overlay">
                            <div class="overlay-stats">
                                <span><i class="fa-solid fa-list"></i> <?php echo $manga['chapters_count']; ?> Chapters</span>
                                <span><i class="fa-solid fa-eye"></i> <?php echo $manga['views_count']; ?> Views</span>
                            </div>
                        </div>
                    </div>

                    <div class="card-info">
                        <h3><?php echo $manga['manga_titles']; ?></h3>
                        <p><?php echo $manga['manga_authors']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- RIGHT SIDEBAR -->
    <div class="sidebar">

        <div class="official">
            <h4>Official Ma(n)gabook Account</h4>
            <div class="official-social">
            <a href="#"><i class="fa-brands fa-discord"></i></a>
            <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="#"><i class="fa-brands fa-facebook"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            </div>
        </div>

        <div class="hottest">
            <div class="hot-header">
                <span>Hottest</span>
                <a>View all ></a>
            </div>

                <?php 
                    $rank = 1;
                    foreach ($hottestManga as $hot): 
                ?>
                <div class="hot-item">
                    <span class="rank"><?php echo $rank++; ?></span>

                    <img src="../uploads/<?php echo $hot['manga_cover_image']; ?>" class="thumb">

                    <div class="hot-info">
                        <h4><?php echo $hot['manga_titles']; ?></h4>
                        <p><?php echo $hot['manga_authors']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</div>
<footer class="footer">
    <div class="footer-container">
        <div class="footer-left">
            <div class="footer-logo">
                <img src="../assets/chopper.png" alt="chopper-logo">
                <h2>Ma(n)gabook</h2>
            </div>
            <p>Your favorite sanctuary for reading manga online. Join our community and keep track of your adventure.</p>
        </div>

        <div class="footer-links">
            <h4>Quick Links</h4>
            <a href="#">Latest Updates</a>
            <a href="#">Popular Manga</a>
            <a href="#">New Releases</a>
            <a href="#">Community</a>
        </div>

        <div class="footer-links">
            <h4>Support</h4>
            <a href="#">About Us</a>
            <a href="#">Terms of Service</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Contact Us</a>
        </div>

        <!-- I don't have any links to put here yet po, kaya ginawa ko po munang static or not php -->
        <div class="footer-links">
            <h4>Follow Us</h4>
            <div class="social-icons">
                <a href="#"><i class="fa-brands fa-discord"></i></a>
                <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="#"><i class="fa-brands fa-facebook"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <hr>
        <p>&copy; 2026 Ma(n)gabook. All rights reserved. Built with <i class="fa-solid fa-heart"></i> for Manga lovers.</p>
    </div>
</footer>
</body>
</html>