<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

if (isset($_GET['pfp']) && is_numeric($_GET['pfp']) && isset($_SESSION['user']['id'])) {
    $pfp = (int) $_GET['pfp'];

    // Optional: Limit valid range
    if ($pfp >= 1 && $pfp <= 10) {
        $sql = "UPDATE profiles SET pfp = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $pfp, $_SESSION['user']['id']);
        mysqli_stmt_execute($stmt);

        $_SESSION['user']['pfp'] = $pfp;
    }

    header("Location: index.php?pfp=updated");
    exit();
}
?>

<!-- 2. Show selectable profile pictures -->
<?php if (!isset($_SESSION['user']['pfp']) || $_SESSION['user']['pfp'] == 0): ?>
    <div class="pfp-selection">
        <p>Select a character for your profile picture:</p>
        <?php for ($i = 1; $i <= 10; $i++): ?>
            <a href="pfp_update.php?pfp=<?= $i ?>">
                <img class="pfp-icons" src="assets/pfp<?= $i ?>.jpg" alt="pfp<?= $i ?>" id="<?= $i ?>">
            </a>
        <?php endfor; ?>
    </div>
<?php else: ?>
    <p>Your profile picture has been updated.</p>
<?php endif; ?>