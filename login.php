<?php
require_once 'db.php';
include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title> <!-- Title for the Login page -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<main class="container">
  <?php if (isset($_GET['error'])): ?>
    <?php if ($_GET['error'] == 'wrongpassword'): ?>
      <h2>Login Failed... Wrong Password</h2>
    <?php elseif ($_GET['error'] == 'nouserfound'): ?>
      <h2>Login Failed... No such user found</h2>
      <?php endif; ?>
    <?php else: ?>
      <h2>Login</h2>
  <?php endif; ?>
  <form action="login_process.php" method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <br><br>
      <input type="password" name="password" placeholder="Password" required>
      <br><br>
      <button type="submit">Login</button>
  </form>
</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>