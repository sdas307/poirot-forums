<?php
include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Poirot Book Club</title>

  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="css/style.css">
</head>

<body>

  <!-- Main Content -->
  <div class="container">
    <h1 class="heading">Welcome to the Poirot Book Discussion Forum</h1>
    <p>This is a space for lovers of Agatha Christie's famous detective to share thoughts, theories, and reviews.</p>

    <?php if (isset($_SESSION['user'])): ?>
      <div class="card">
        <h2>Hello, <?= htmlspecialchars(string: $_SESSION['user']['username']) ?>!</h2>

        <!-- Profile picture select -->
        <?php include 'pfp_select.php'; ?>

        <!-- <p>Jump into a discussion or create a new thread!</p> -->
      </div>

    <!-- Ask the user to register or login -->
    <?php else: ?>
      <div class="card">
        <p>Please <a href="login.php">login</a> or <a href="register.php">register</a> to join the conversation.</p>
      </div>
    <?php endif; ?>
  </div>

  <?php include 'includes/footer.php'; ?>

</body>
</html>
