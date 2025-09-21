<?php
session_start();

// Require login
if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit();
}

// Grab GET parameter
$userId = $_GET["user"] ?? null;
$user = $_SESSION["user"];

// Simple check: ID must match session user
if ((int)$userId !== $user["id"]) {
    die("Invalid user ID.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profile</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card p-4 shadow-sm">
    <h2>Welcome, <?php echo htmlspecialchars($user["name"]); ?>!</h2>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user["email"]); ?></p>
    <p><strong>User ID (from GET):</strong> <?php echo $userId; ?></p>
    <a href="logout.php" class="btn btn-danger mt-3">Logout</a>
  </div>
</div>
</body>
</html>
