<?php
session_start();
include "config.php"; // must provide $conn (PDO)

// Require admin login
if (!isset($_SESSION['admin_id'])) {
    echo "<script>alert('Please login first'); window.location.href='login.php';</script>";
    exit;
}

// Handle delete if requested (using GET to match your UI)
// NOTE: using GET for deletes is not ideal for production — prefer POST + CSRF tokens.
if (isset($_GET['delete']) && !empty($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    // Use prepared statement to delete
    $stmt = $conn->prepare("DELETE FROM `user` WHERE user_id = ?");
    $stmt->execute([$delete_id]);

    header("Location: admin-user.php");
    exit;
}

// Fetch users
// Adjust selected columns if your table uses different column names
$stmt = $conn->prepare("SELECT user_id, user_fname, user_lname, user_email FROM `user` ORDER BY user_id DESC");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin - Users</title>
  <link rel="stylesheet" href="css/admin-user.css">
</head>
<body>
  <?php include "admin-nav.php"; ?>

  <h1 class="label">Registered Users</h1>

  <div class="box-container">
    <?php if (!empty($users)): ?>
      <?php foreach ($users as $user): ?>
        <div class="box">
          <p><strong>User ID :</strong> <?= htmlspecialchars($user['user_id']); ?></p>
          <p><strong>Name :</strong>
            <?= htmlspecialchars($user['user_fname'] ?? '') ?>
            <?= htmlspecialchars($user['user_lname'] ?? '') ?>
          </p>
          <p><strong>Email :</strong> <?= htmlspecialchars($user['user_email'] ?? ''); ?></p>

          <form class="user-form" method="get" action="" onsubmit="return confirm('Are you sure delete this user?');">
            <input type="hidden" name="delete_id" value="<?= (int)$user['user_id']; ?>" />
            <input class="user-btn" type="submit" name="delete" value="Delete" />
          </form>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="text-align:center;">No users found.</p>
    <?php endif; ?>
  </div>
</body>
</html>
