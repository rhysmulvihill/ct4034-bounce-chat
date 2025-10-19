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
        <style>
            #blockButton {
                all: revert !important;
                margin-top: 3px !important;
            }

            #unblockButton {
                all: revert !important;
                margin-top: 5px !important;
            }

            .blocked_user {
                display: inline-block;
                margin-right: 10px;
                border: 2px solid black;
                padding: 5px 5px;
                border-radius: 6px;
                margin-bottom: 10px;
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

        <div class="post_new">

            <div class="friendlist">
                <!-- Simple layout for posts using div elements, and the .post_box class for styling -->


                <div class="blockedList">
                    <div class="post_box">
                        <h3>List of users you have blocked:</h3>
                        
                        <?php
                        // retrieve the user id of the currently logged in user
                        require_once('../includes/dbh.inc.php');
                        $userid = $_SESSION['userid'];

                        // retrieve the list of blocked users for the current user
                        $query = "SELECT usersId, usersFirstName, usersLastName FROM users WHERE usersId IN (
                                SELECT toUserId FROM block WHERE fromUserId = '$userid')";
                        $result = mysqli_query($conn, $query);

                        // iterate over the results and display them in the HTML
                        while($row = mysqli_fetch_assoc($result))
                        {
                            $blockedUserId = $row['usersId'];
                            $blockedUserName = $row['usersFirstName'] . " " . $row['usersLastName'];
                        ?>
                        
                        <div class="blocked_user">
                            <strong><?php echo $blockedUserName ?></strong>
                            <form action="../includes/unblock.inc.php" method="post">
                                <input id="unblockButton" name="unblock" type="submit" value="Unblock">
                                <input type="hidden" name="blockedUserId" value="<?php echo $blockedUserId ?>">
                            </form>
                        </div>
                        
                        <?php
                        }
                        ?>
                        
                    </div>
                    <br>
                </div>



                

                
                <?php
                // retrieve the user id of the currently logged in user
                require_once('../includes/dbh.inc.php');
                $userid = $_SESSION['userid'];

                $query = "SELECT usersId, usersFirstName, usersLastName 
                FROM users 
                LEFT JOIN block b1 ON b1.toUserId = users.usersId AND b1.fromUserId = '$userid'
                LEFT JOIN block b2 ON b2.fromUserId = users.usersId AND b2.toUserId = '$userid'
                WHERE users.usersId != '$userid' AND b1.toUserId IS NULL AND b2.fromUserId IS NULL";

                $result = mysqli_query($conn, $query);
                ?>

                


                <table style="background-color: white;">
                    <tr>
                        <th>Name</th>
                        <th style="width: 100%;">Messages</th>
                    </tr>
                    
                        <!-- iterate over the results and display them in the HTML -->
                        <?php
                        while($row = mysqli_fetch_assoc($result))
                        {
                            $friendId = $row['usersId'];
                        ?>
                    
                    <tr>
                        <td><strong><?php echo $row['usersFirstName'] . " " . $row['usersLastName'];?> </strong> <br><br>
                        <form action="../includes/block.inc.php" method="post">
                            <input style="display: none;" name="friendID" value="<?php echo $friendId ?>">
                            <button id="blockButton" onclick="blockUser();" name="blockButton" type="submit">Block</button>

                            <script>
                            //show a confirmation and redirect to the delete profile script
                            function blockUser() {
                                if (confirm("Are you sure you want to block this user? You will not be able to message each other until you unblock them.")) {
                                    location.href = '../includes/block.inc.php';
                                }
                            }
                            </script>
                        </form>
                        </td>
                        <td>
                            

                            <?php
                            require_once('../includes/dbh.inc.php');
                            $friendId = $row['usersId'];
                            $userid = $_SESSION['userid'];

                            $incoming = "SELECT m.fromUsersId, m.toUsersId, m.message, m.date, 
                            u1.usersFirstName AS fromFirstName, u2.usersFirstName AS toFirstName
                            FROM messages m
                            JOIN users u1 ON u1.usersId = m.fromUsersId
                            JOIN users u2 ON u2.usersId = m.toUsersId
                            LEFT JOIN block b1 ON b1.toUserId = m.fromUsersId AND b1.fromUserId = m.toUsersId
                            LEFT JOIN block b2 ON b2.toUserId = m.toUsersId AND b2.fromUserId = m.fromUsersId
                            WHERE ((m.toUsersId = '$userid' AND m.fromUsersId = '$friendId') OR
                            (m.toUsersId = '$friendId' AND m.fromUsersId = '$userid')) AND
                            (b1.toUserId IS NULL AND b1.fromUserId IS NULL AND b2.toUserId IS NULL AND b2.fromUserId IS NULL)
                            ORDER BY m.date ASC";



                            
                            $inc_result = mysqli_query($conn, $incoming);
                            ?>



                            <?php
                                while($row2 = mysqli_fetch_assoc($inc_result))
                                {
                            ?>

                            
                            <?php
                            if ($row2['fromUsersId'] == $userid) {
                                echo '<div style="text-align: right;">';
                                echo '<strong>' . $row2['fromFirstName'] . " - " . $row2['date'];
                                echo '<br>';
                                echo '</strong>' . $row2['message'];
                                echo '</div>';
                                echo '<hr>';
                                
                            }
                            else {
                                echo '<strong>' . $row2['fromFirstName'] . " - " . $row2['date'];
                                echo '<br>';
                                echo '</strong>' . $row2['message'];
                                echo '<hr>';
                                
                            }
                            ?>

                            
                            

                            <?php
                                }
                            ?>
                            <form action="../includes/messages.inc.php" autocomplete="off" method="POST">
                                <input type="text" name="message" placeholder="Send message..." required>
                                <input style="display: none;" type="text" name="toUsersId" value="<?php echo $row['usersId'];?>">    
                                <button type="submit" name="submit">Send</button>
                            </form>

                        </td>
                        
                        <?php
                        }
                        ?>
                    </tr>
                </table>


                


                
                

               

            
            </div>

        </div>

    </body>

</html> 