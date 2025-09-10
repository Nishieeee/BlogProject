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
  <link rel="stylesheet" href="../assets/styles/style.css">
</head>
<body>
  <Header>
        <div class="header-container">
            <div class="logo">
                <h3><?= isset($_SESSION['username']) ? 'Hello, ' . $_SESSION["username"] . "!" : 'Blog'; ?></h3>
            </div>
            <nav>
                <ul class="nav-list">
                    <li class="nav-item"><a href="">Posts</a></li>
                    <li class="nav-item"><a href="profile.php">My Profile</a></li>
                    <li class="nav-item"><a href="">About</a></li>
                    <li class="nav-item"><a href="">Contact</a></li>
                </ul>
            </nav>
            <div class="auth-button">
                <button id="authButton" onClick="window.location.href='loginPage.php'" class="<?= isset($_SESSION) ?'logout' : 'login'; ?>"><?= isset($_SESSION['username']) ? 'Logout' : 'login'; ?></button>
                <button id="authButton" onClick="window.location.href='registerPage.php'" class="<?= isset($_SESSION['username']) ? 'd-none' : '' ?>">Register</button>
            </div>
        </div>
    </Header>
  <main>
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
    <nav class="search-nav" style="margin: 10px; gap: 5px;">
      <div class="search-container">
        <h4>Search Post</h4>
        <input type="search" name="searchpost" id="search-input" placeholder="search...">
      </div>
      <div>
        <button onClick="window.location.href='addPost.php'" id="newPostBtn"> <span>+</span> New Post</button>
      </div>
    </nav>
      <div class="myPost-card">
        <div class="post-container">

        </div>
      </div>
  </main>
  <div class="dialog">
    <div class="dialog-container">
      <div class="dialog-header">
        <h1>Comments</h1>
        <button id="close-btn"><h4>X</h4></button>
      </div>
    <div class="comments-lists">
      <!-- Comments are displayed here -->               
    </div>
    <div class="comment-input">
      <form id="commentForm" class="commentForm">
        <input type="text" name="comment" id="comment" placeholder="comment..." required>
        <input type="submit" id="submitComment" value="Submit" placeholder="Submit">
      </form>
    </div>
    </div>
 </div>
  <script type="module" src="../assets/js/profile.js"></script>
</body>
</html>
