<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog site</title>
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
        <nav class="search-nav">
            <div class="search-container">
                <h4>Search Post</h4>
                <input type="search" name="searchpost" id="search-input" placeholder="search...">
            </div>
            <div>
                <button onClick="window.location.href='addPost.php'" id="newPostBtn"> <span>+</span> New Post</button>
            </div>
        </nav>
        <section class="container">
            <div class="posts-container">
                <!-- Post are displayed here -->
            </div>
        </section>
    </main>
    <footer></footer>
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

    <script type="module" src="../assets/js/opencomment.js"></script>
    <script type="module" src="../assets/js/displayPosts.js"></script>
    <script type="module" src="../assets/js/likepost.js"></script>
    <script src="../assets/js/submitComment.js"></script>
    <script>    
        document.querySelector(".logout").addEventListener("click", async () => {
        fetch("../api/auth/logout.php")
            .then((res) => res.json())
            .then((data) => {
            if (data.success) {
                alert("log out successfully");
                logout.classlist.remove("logout");
                window.location.href = "index.php";
            }
            });
        });
    </script>
</body>
</html>