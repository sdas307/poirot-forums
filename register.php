<?php
require_once 'db.php';
include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title> <!-- Title for Register page -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="container">
        <h2>Register</h2>
        <form action="register_process.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <br><br>
            <input type="password" name="password" placeholder="Password" required>
            <br><br>
            <button type="submit">Sign Up</button>
        </form>
    </main>
    
    <?php include 'includes/footer.php'; ?>

</body>
</html>