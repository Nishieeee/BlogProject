<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlogSite</title>
    <link rel="stylesheet" href="../assets/styles/register.css">
</head>
<body>
    <main>
        <form class="loginForm" id="loginForm">
            <div class="login-container">
                <div class="login-header">
                    <h2>Login</h2>
                </div>
                <div class="login-input">
                    <input type="text" name="username" id="username" placeholder="Username" required>
                    <input type="password" name="password" id="password" placeholder="Password" required>
                    <p style="color:red; font-size:small;" id="login_error"></p>
                    <input type="submit" value="Sign In" class="signin">
                </div>
                <div class="gt-signup">
                    <p><span>Don't have an account?</span> <a href="registerPage.php">Sign up</a></p>
                </div>
            </div>
        </form>
    </main>
    <script src="../assets/js/logIn.js"></script>
</body>
</html>