<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Admin Login</title>
        <!--Favicon-->
        <link rel="icon" type="image/xicon" href="../img/favicon.ico">
        <link rel="stylesheet" href="../css/styles.css">
    <body>
        <section class="topnav" id="myTopnav">
            <a href="../home(logged_out).php" class="homeleft">Home</a>
            <a href="../users/loginpage.php">Log In</a>
            <a href="../users/signuppage.php">Sign Up</a>
            <a href="javascript:void(0);" class="icon" onclick="myFunction()">&#9776;</a>
        </section>

        <!--Toggle between adding and removing the "responsive" class to topnav when the user clicks on the icon-->
        <script src="../javascript/js.js"> </script>
        <!--BC LOGO-->
        <img src="../img/bc_logo.png" alt="BounceChat Logo" class="centre">
        
            <!--Creates a form for admin login-->
        
        <div class="form-center">
            <form action="../includes/adminlogin.inc.php" method="post" style="text-align:left;">
                <h1 id="logintitle">Administrator Login</h1>
                <input type="text" name="uid" placeholder="Email..." required><br>
                <input type="password" name="pwd" placeholder="Password..." required><br>
                <button type="submit" name="submit">Log In</button>
            </form>
            
        </div>

        


        
    </body>   

</html>
