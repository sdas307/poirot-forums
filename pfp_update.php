<?php
include 'includes/header.php';
require_once 'db.php';

if (isset($_GET['pfp']) && is_numeric($_GET['pfp']) && isset($_SESSION['user']['id'])) {
    $pfp = (int) $_GET['pfp'];

    // Optional: validate range (e.g., 0–9)
    if ($pfp >= 1 && $pfp <= 10) {
        $sql = "UPDATE profiles SET pfp = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $pfp, $_SESSION['user']['id']);
        mysqli_stmt_execute($stmt);

        $_SESSION['user']['pfp'] = $pfp;
    }
}
header("Location: index.php?pfp=updated");
exit();
