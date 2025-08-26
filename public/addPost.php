<?php 
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlogSite</title>
    <link rel="stylesheet" href="../assets/styles/postpage.css">
</head>
<body>

    <main>
        <form id="post">
            <div class="container">
                <div class="header">
                    <h1><?= isset($_SESSION['username']) ? "Hello, " . $_SESSION['username'] . "!" : "Hello, Guest!"  ?></h1>
                </div>
                <div class="content">
                    <h2>Got anything to Share?</h2>
                    <input type="text" name="title" id="title" placeholder="Title">
                    <input type="text" name="content" id="content" placeholder="content">
                    <div class="additional">
                        <div>
                            <h5>Add tags:</h5>
                            <input type="text" name="tag" id="tag" placehoder="Tag">
                        </div>
                        <div>
                            <input type="file" name="image" id="image" placeholder="image" >
                        </div>
                        <div class="submit-btn">
                            <input type="submit" value="Post" name="submit">
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </main>
    <!-- <form id="post">
        <input type="text" name="title" id="title" placeholder="title">
        <input type="text" name="content" id="content" placeholder="content">
        <input type="text" name="tag" id="tag" placehoder="tag">
        <input type="file" name="image" id="image" placeholder="image">
        <input type="submit" value="Submit">
    </form> -->
    <script src="../assets/js/newPost.js"></script>
</body>
</html>