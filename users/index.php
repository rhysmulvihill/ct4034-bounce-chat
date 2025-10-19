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
        <link rel="stylesheet" href="../css/styles.css">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/xicon" href="../img/favicon.ico">
        <style>
            #actionButtons {
                all: revert !important;
                background-color: #4267B2 !important;
                color: white !important;
                border: none !important;
                border-radius: 4px !important;
                cursor: pointer !important;
                margin-bottom: 5px !important;
                padding-top: 10px !important;
                padding-bottom: 8px !important;
            }
        </style>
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

        <!-- Posts area -->
        <div class="post_new">
            <?php 
             $fname = $_SESSION['fname'];
            ?>
            <h2 style="text-align:center;">Welcome to your timeline, <?php echo $fname ?>.</h2>

            <form class="myForm" action="../includes/posts.inc.php" method="post" autocomplete="off" enctype="multipart/form-data">
                <div class="post_box">
                    <input id="reportmsg" type="text" name="posttext" placeholder="What's on your mind?"></input>
                    <img style="padding-bottom: 15px; height: 300px; width: 300px; color: white; display: none;" id="blah" src="#" alt="Share a photo?"/>
                    <div style="display: none;" id="map"></div>
                    <input type="hidden" name="latitude" value="">
                    <input type="hidden" name="longitude" value="">
                    <input onclick="showElement()" accept="image/*" type='file' name="imgInp" id="imgInp" hidden/><br><br>
                    
                    <script src="../javascript/img_none.js"></script>
                    <script src="../javascript/img.js"></script>
                    <script src="../javascript/postlocation.js"></script>

                    <input onclick="showMap(); getLocation();" name="postlocation" id="api_button" hidden>
                    <button id="post_button" name="submit" type="submit" hidden></button>

                    <!-- Only way to style a file submit button is style a label which directs to the button -->
                    <label for="imgInp">Upload Image</label>
                    <label for="api_button">Your Location</label>
                    <label for="post_button">Post</label>
                    <br>
                </div>
            </form>

           
            <?php
                if (isset($_GET["error"])) {
                    if ($_GET["error"] == "emptyinput") {
                        echo "<p class=\"errormessages\">At least one out of text, image, or location is required to post!</p>";
                    }
                    else if ($_GET["error"] == "none") {
                        echo '<script>alert("Success!")</script>';
                    }
                }
            ?>
        </div>
       

        <!-- Simple layout for posts using div elements, and the .post_box class for styling -->
        <div class="post_new" id="post_column">
            <?php
                if (isset($_GET["error"])) {
                    if ($_GET["error"] == "emptyComment") {
                        echo "<p class=\"errormessages\">Comment can not be empty.</p>";
                    }
                }
            ?>
        
            <?php
            require_once('../includes/dbh.inc.php');
            $userid = $_SESSION['userid'];
            # This query gets information from the posts table and matches the usersId to each other, thus  displaying the correct names for the posts.
            $query = "SELECT p.postId, p.usersId, p.post, p.image, p.latitude, p.longitude, p.date, 
            (SELECT COUNT(*) FROM comments WHERE postId = p.postId) AS commentCount, 
            p.likes, c1.usersFirstName, c1.usersLastName 
            FROM posts AS p 
            LEFT JOIN users AS c1 ON p.usersId=c1.usersId 
            ORDER BY postId DESC;";
            $result = mysqli_query($conn, $query);

            ?>

        
            <!-- While loop starts off displaying posts from posts table and users table -->
            <?php
                while($row = mysqli_fetch_assoc($result))
                {
            ?>

            <!-- Thw while loop will loop the following div which contains variables containing informatiom from the database -->
            <div class="post_box">
                <p><strong><?php echo $row['usersFirstName'] . " " . $row['usersLastName']; ?> </strong></p>
                <p><?php echo $row['post']; ?></p>

                <?php if ($row['image'] != null) { ?>
                    <img style="width: 300px; height: 300px;" src="<?php echo $row['image']; ?>" alt="Post image"><br><br>
                <?php } ?>

                <!-- Google Maps API takes the latitude and longitude which was inputted into the database and displays a google map in an -->

                <?php if ($row['latitude'] && $row['longitude'] != null) { ?>
                    <div class="inpostmap">
                        <iframe src="https://maps.google.com/maps?q=<?php echo $row['latitude']; ?>, <?php echo $row['longitude']; ?>&amp;z=9&amp;output=embed"></iframe><br><br>
                    </div>
                <?php } ?>


                <!-- Like button contains a link to the comment page (where comment code is executed) - postId is passed through the link so its available -->
                <a href="../includes/likes.inc.php?postId=<?php echo $row['postId']; ?>">Like</a><span style="font-size:medium"> <?php echo $row['likes']; ?> Likes <?php echo $row['commentCount']; ?> Comments <strong><?php echo $row['date']; ?></strong></span>
                
                <!-- Comments form -->
                <div class="comments">

                    <form action="../includes/comments.inc.php?postId=<?php echo $row['postId']; ?>" class="commentForm" method="post">
                        <input style="width: 50%; height: 34px;" id="comment-field" type="text" name="comment" placeholder="Comment here..." required>
                        <button id="actionButtons" name="comment-submit" type="submit">Send</button>
                    </form>

        
                    <!-- SQL Statement matches the comment with the post, and user. -->
                    <?php 
                    $sql = "SELECT c.commentId, c.postId, c.usersId, c.comment, c.date, p.postId, p.usersId, u.usersFirstName, u.usersLastName 
                    FROM comments AS c 
                    LEFT JOIN posts AS p ON c.postId=p.postId 
                    LEFT JOIN users AS u ON c.usersId=u.usersId 
                    WHERE c.postId={$row['postId']} 
                    ORDER BY commentId DESC;";
                    $result2 = mysqli_query($conn, $sql);
                    ?>

                    <?php
                        while($row2 = mysqli_fetch_assoc($result2))
                        {
                    ?>

                    <p><strong><?php echo $row2['usersFirstName'] . " " . $row2['usersLastName'] . ":" ?> </strong> <span><?php echo $row2['comment'];?></span>


                    <?php
                        }
                    ?>
                    
                </div>

            </div>
            <br>
            <?php
                }
            ?>
            
        </div> 

            
                
        
    </body>
</html>  