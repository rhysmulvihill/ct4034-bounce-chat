<!DOCTYPE html>
<html lang="en">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>BounceChat</title>
        <!--Favicon-->
        <link rel="icon" type="image/xicon" href="./img/favicon.ico">
        <link rel="stylesheet" href="css/styles.css">
    </head>

    <body>
        <section class="topnav" id="myTopnav">
            <a href="home(logged_out).php" class="homeleft" class="active">Home</a>
            <a href="users/loginpage.php">Log In</a>
            <a href="users/signuppage.php">Sign Up</a>
            <a href="javascript:void(0);" class="icon" onclick="myFunction()">&#9776;</a>
        </section>

        <!--Toggle between adding and removing the "responsive" class to topnav when the user clicks on the icon-->
        <script src="javascript/js.js"> </script>

        <!--Style the home ladning page for users who are visiting-->
        <div class="container">
			<div class="hero-image">
				<div class="hero-text">
					<h2 style="font-size: 40px;">Welcome to</h2>
                    <h1>Bounce Chat!</h1>
					<p>Connect with your friends, share your thoughts and more!</p>
					<br>
                    <a id="landing-a"href="./users/signuppage.php" class="signup-button">Sign Up Now</a>
				</div>
			</div>
			<div class="features">
				<div class="feature">
					<h2>Share your thoughts</h2>
					<p>Share your thoughts, feelings and ideas with your friends.</p>
				</div>
				<div class="feature">
					<h2>Stay connected</h2>
					<p>Stay connected with your friends and family, no matter how far apart you are.</p>
				</div>
				<div class="feature">
					<h2>Discover new things</h2>
					<p>Discover new things, get inspired and meet new people.</p>
				</div>
			</div>
		</div>

    </body>   

</html>