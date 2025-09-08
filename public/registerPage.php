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
        <form class="registerForm" id="registerForm">
            <div class="login-container">
                <div class="login-header">
                    <h2>Register</h2>
                </div>
                <div class="login-input">
                    <input type="text" name="username" id="username" placeholder="Username">
                    <p style="color: red; font-size: smaller;" id="username_error"></p>
                    <input type="password" name="password" id="password" placeholder="Password" >
                    <p style="color: red; font-size:smaller;" id="password_error"></p>
                    <input type="password" name="Cnfrmpassword" id="Cnfrmpassword" placeholder="Confirm Password">
                    <p style="color: red; font-size:smaller;" id="confirm_password_error"></p>
                    <input type="submit" value="Sign Up" class="signin">
                </div>
                <div class="gt-signup">
                    <p><span>have an account?</span> <a href="loginPage.php">Sign in</a></p>
                </div>
            </div>
        </form>
    </main>
    <script src="../assets/js/register.js"></script>
</body>
</html>