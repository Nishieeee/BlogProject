<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlogSite</title>
    <link rel="stylesheet" href="profile.css">
</head>
<body>
    
    <?php 
        session_start();
        
        if($_SESSION['username']) {
            $name = $_SESSION['username'];
        }
    ?>
    <?php if($name) { ?>
        <h1>My Profile</h1>
        <h2>My name is <?= "$name" ?> !</h2>
    <?php } else {?>
        <h1>Not Logged In</h1>
        <h2>Please log in</h2>
    <?php } ?>
</body>
</html>