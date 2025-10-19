<!DOCTYPE html>
<html lang="en">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>BounceChat Sign up</title>
        <!--Favicon-->
        <link rel="icon" type="image/xicon" href="../img/favicon.ico">
        <link rel="stylesheet" href="../css/styles.css">
    </head>

    <body>
        <section class="topnav" id="myTopnav">
            <a href="../home(logged_out).php" class="homeleft" class="active">Home</a>
            <a href="../users/loginpage.php">Log In</a>
            <a href="../users/signuppage.php">Sign Up</a>
            <a href="javascript:void(0);" class="icon" onclick="myFunction()">&#9776;</a>
        </section>

        <!--Toggle between adding and removing the "responsive" class to topnav when the user clicks on the icon-->
        <script src="../javascript/js.js"> </script>

    
        <img src="../img/bc_logo.png" alt="BounceChat Logo" class="centre">

        <!--Creates a form for user registration. Registration uses Procedural PHP-->
        <div class="form-center">
            <form action="../includes/signup.inc.php" method="post" style="text-align:left;">
                <h1 id="signuptitle">Create Your Account</h1>      
                <input type="text" name="fname" placeholder="First name..."><br>
                <input type="text" name="lname" placeholder="Last name..."><br>
                <input type="text" name="uid" placeholder="Username..."><br>
                <input type="text" name="email" placeholder="Email..."><br>
                <input type="password" name="pwd" placeholder="Password..."><br>
                <input type="password" name="pwdrepeat" placeholder="Repeat password..."><br>    
                <button type="submit" name="submit">Sign Up</button>
            </form>
        </div>
        <div class="signupmessage">
            <!-- PHP code presents errors in text with <p> tags that alerts them of the error
            they have encountered -->
            <?php
                if (isset($_GET["error"])) {
                    if ($_GET["error"] == "emptyinput") {
                        echo "<p class=\"errormessages\">All fields are required!</p>";
                    }
                    else if ($_GET["error"] == "invalidusername") {
                        echo "<p class=\"errormessages\">This username is invalid!</p>";
                    }
                    else if ($_GET["error"] == "invalidemail") {
                        echo "<p class=\"errormessages\">This email is invalid!</p>";
                    }
                    else if ($_GET["error"] == "passwordsnotequal") {
                        echo "<p class=\"errormessages\">Passwords do not match. Try again!</p>";
                    }
                    else if ($_GET["error"] == "usernametaken") {
                        echo "<p class=\"errormessages\">This username already exists. Try again!</p>";
                    }
                    else if ($_GET["error"] == "stmtfailed") {
                        echo "<p class=\"errormessages\">Something went wrong. Try again!</p>";
                    }
                    else if ($_GET["error"] == "none") {
                        echo "<p class=\"successopp\">Success. Go To Log In.</p>";
                    }
                }
            ?>
        </div>
    </body>   
</html>