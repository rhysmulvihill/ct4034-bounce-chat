<?php
    session_start();
    if (!isset($_SESSION["useruid"])) {
        header("location: ../users/loginpage.php");
        exit;
    }
?>
    
<!DOCTYPE html>
<html lang="en">
    <head>
        <title>BounceChat</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/xicon" href="../img/favicon.ico">
        <link rel="stylesheet" href="../css/styles.css">
    </head>

    <body>
        <!--Navbar-->
        <div class="topnav" id="myTopnav">
            <!--PHP code which makes navigation and pages only visible to logged in users-->
            <?php
                if (isset($_SESSION["useruid"])) {
                    echo '<a href="../users/index.php" class="homeleft">Home</a>';
                    echo '<a href="../includes/logout.inc.php">Logout</a>';
                    echo '<a href="../users/profile.php">Profile</a>';
                    echo '<a href="../users/reportusers.php">Report</a>';
                    echo '<a href="../users/privatemessage.php">Private Messages</a>';
                    echo '<a href="../users/friendspage.php">Friends</a>';
                    echo '<a href="javascript:void(0);" class="icon" onclick="myFunction()">&#9776;</a>';
                }
            ?>  
        </div>
        <!--Toggle between adding and removing the "responsive" class to topnav when the user clicks on the icon-->
        <script src="../javascript/js.js"> </script>

        <!-- Profile area -->
        <div class="post_new">
            <h2 style="text-align:center;">Your Profile</h2>
            <div class="post_box">
                <div class="profile-details">
                    <?php
                    $useruid = $_SESSION['useruid'];
                    $userid = $_SESSION['userid'];
                    $fname = $_SESSION['fname'];
                    $lname = $_SESSION['lname'];
                    $email = $_SESSION['email'];

                    ?>
                    <p><strong>First Name:</strong><br> <?php echo $fname ?></p>
                    <p><strong>Last Name:</strong><br> <?php echo $lname ?></p>
                    <p><strong>Username:</strong><br> <?php echo $useruid ?></p>
                    <p><strong>Email:</strong><br> <?php echo $email ?></p>
                    <p><strong>User ID:</strong><br> <?php echo $userid ?></p>
                </div>
            </div>

          
        </div>
    </body>
</html> 