<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poirot Forum</title>

    <!-- Preconnect for faster font loading -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Baskerville Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400..900&family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="/css/style.css">

</head>

<body>
    <header>

        <!-- Navigation Bar -->
        <div class="navbar">
            <div class="logo"><a href="index.php">Poirot Club</a></div>
            <div class="menu">
                <?php if (isset($_SESSION['user'])): ?>
                    <?php
                    $username = htmlspecialchars($_SESSION['user']['username']);
                    if (isset($_SESSION['user']['pfp']) && ($_SESSION['user']['pfp'] > 0)) {
                        $pfpId = (int) $_SESSION['user']['pfp'];
                        $pfpPath = "assets/pfp$pfpId.jpg";
                    }
                    else { // Default pfp
                        $pfpId = 0;
                        $pfpPath = "assets/pfp$pfpId.jpg";
                    }
                    ?>
                    <div class="dropdown">
                        <button class="dropbtn">
                            <img src="<?= $pfpPath ?>" class="nav-pfp" alt="pfp">
                            <?= $username ?> ▾
                        </button>
                        <div class="dropdown-content">
                            <a href="profile.php">View Profile</a>
                            <a href="settings.php">Settings</a>
                            <a href="logout.php">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>

    </header>