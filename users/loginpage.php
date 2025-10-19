<!DOCTYPE html>
<html lang="en">
    <head>
        <title>BounceChat Log in</title>
        <!--Favicon-->
        <link rel="icon" type="image/xicon" href="../img/favicon.ico">
        <link rel="stylesheet" href="../css/styles.css">
    <body>
        <section class="topnav" id="myTopnav">
            <a href="../home(logged_out).php" class="homeleft" class="active">Home</a>
            <a href="loginpage.php">Log In</a>
            <a href="signuppage.php">Sign Up</a>
            <a href="javascript:void(0);" class="icon" onclick="myFunction()">&#9776;</a>
        </section>

        <!--Toggle between adding and removing the "responsive" class to topnav when the user clicks on the icon-->
        <script src="../javascript/js.js"> </script>
        <!--BC LOGO-->
        <img src="../img/bc_logo.png" alt="BounceChat Logo" class="centre">
        
            <!--Creates a form for user login-->
        
        <div class="form-center">
            <form action="../includes/login.inc.php" method="post" style="text-align:left;">
                <h1 id="logintitle">Login to Your Account</h1>
                <input type="text" name="uid" placeholder="Username/Email..."><br>
                <input type="password" name="pwd" placeholder="Password..."><br>
                <button type="submit" name="submit">Log In</button>
                <br>
                <a href="../admin/adminlogin.php">Admin Log in</a>
            </form>
        </div>
        <div class="signupmessage">
            <!-- PHP code presents errors in text with <p> tags that alerts them of the error
            they have encountered -->
            <?php
                if (isset($_GET["error"])) {
                    if ($_GET["error"] == "emptyinput") {
                        echo "<p class=\"loginerror\">All fields are required!</p>";
                    }
                    else if ($_GET["error"] == "wronglogin") {
                        echo "<p class=\"loginerror\">Incorrect login credentials!</p>";
                    }
                    else if ($_GET["error"] == "suspended") {
                        echo "<p class=\"loginerror\">Your account is suspended! Access to your account has been denied.</p>";
                    }
                    else if ($_GET["error"] == "documentUploaded") {
                        echo "<p class=\"successopp\">Your passport and information has been uploaded and will be reviewed by the bouncechat team as soon as possble.<br><br> Your account may be unlocked depending on the decison from the team.</p>";
                    }
                }

            ?>
        </div>
        
    </body>   

</html>
