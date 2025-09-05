<?php 
session_start();
$name = $_SESSION['username'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile</title>
  <link rel="stylesheet" href="../assets/styles/profile.css">
</head>
<body>
  <?php if($name): ?>
    <div class="profile-card">
      <img src="../uploads/profile/clein/profilePic.jpg" alt="Profile Picture" class="profile-avatar">
      <h1 class="profile-name"><?= htmlspecialchars($name) ?></h1>
      <p class="profile-username">@<?= strtolower(htmlspecialchars($name)) ?></p>
      
      <div class="profile-actions">
        <button class="edit-btn">Edit Profile</button>
        <button class="logout-btn" onclick="window.location.href='../api/auth/logout.php'">Logout</button>
      </div>
    </div>
  <?php else: ?>
    <div class="not-logged">
      <h1>Not Logged In</h1>
      <h2>Please log in to access your profile</h2>
      <a href="loginPage.php">Go to Login</a>
    </div>
  <?php endif; ?>
</body>
</html>
