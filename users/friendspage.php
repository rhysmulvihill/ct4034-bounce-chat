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

        <!-- Friends area -->

            <h2 style="text-align:center;">Friends</h2>

        
                


            <div class="friendlist">
                <!-- Simple layout for posts using div elements, and the .post_box class for styling -->
                <h3>Friends List</h3>
                

                
                <?php
                // retrieve the user id of the currently logged in user
                require_once('../includes/dbh.inc.php');
                $userid = $_SESSION['userid'];

                $query = "SELECT f.friendRelationId, f.usersId, f.friendId, u.usersFirstName, u.usersLastName, u.usersUid
                FROM friends AS f 
                LEFT JOIN users AS u ON f.friendId = u.usersId 
                WHERE f.usersId = '$userid' 
                UNION
                SELECT f.friendRelationId, f.usersId, f.friendId, u.usersFirstName, u.usersLastName, u.usersUid
                FROM friends AS f 
                LEFT JOIN users AS u ON f.usersId = u.usersId 
                WHERE f.friendId = '$userid' 
                ORDER BY usersFirstName ASC;";
                $result = mysqli_query($conn, $query);
                ?>

                <?php
                // iterate over the results and display them in the HTML
                while($row = mysqli_fetch_assoc($result))
                {
                ?>

                <div class="post_box">
                    <p><strong><?php echo $row['usersFirstName'] . " " . $row['usersLastName'];?> </strong></p>

                </div>
                <br>

                <?php
                }
                ?>

            
                
                <h3>Search and Add Users</h3>
                <?php
                // Function that lets user know they are trying to add a friend they already have
                    if (isset($_GET["error"])) {
                        if ($_GET["error"] == "alreadyfriends") {
                            echo "<p class=\"errormessages\">You are already friends with this user.</p>";
                        }
                    }
                ?>


                <div class="post_box">
                    <form method="POST">
                        <input name="searchUserQuery" type="text" placeholder="Search for users..." required><br><br>
                        <input type="submit" name="searchUser" hidden id="search1">
                        <label style="margin-top: 20px;" for="search1">Search</label>
                    </form>

                    <?php
                    if (isset($_POST['searchUser'])) { // if the search button is clicked
                        $usersId = $_SESSION["userid"]; // get the current user's ID
                    
                        //retrieve search query from the user
                        $search_query = $_POST['searchUserQuery'];
                    
                        require_once '../includes/dbh.inc.php';

                    
                        //execute SQL query to search for user information
                        $sql2 = "SELECT * FROM users WHERE (usersFirstName LIKE '%$search_query%' OR usersLastName " .
                        "LIKE '%$search_query%' OR usersUid LIKE '%$search_query%') AND usersId != '$usersId';";
                        $result2 = mysqli_query($conn, $sql2);

                    
                        //check if there are any results
                        if (mysqli_num_rows($result2) > 0) {
                            
                            //display the search results in a table
                            echo '<table style="margin-top: 20px; background-color: white;">';
                            echo 
                            '<tr>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>User ID</th>
                                <th>Options</th>
                            </tr>';
                            while($row2 = mysqli_fetch_assoc($result2)) {
                                echo '<tr>';
                                echo '<td>' . $row2['usersFirstName'] . '</td>';
                                echo '<td>' . $row2['usersLastName'] . '</td>';
                                echo '<td>' . $row2['usersUid'] . '</td>';
                                echo '
                                    <td>
                                        <form action="../includes/friends.inc.php?usersId=' . $row2['usersId'] . '" method="POST">
                                            <input style="width: 100%;" type="submit" name="fsubmit" value="Add Friend">
                                        </form>
                                    </td>';
                                echo '</tr>';
                            }
                            echo '</table>';
                        } else {
                            echo '<br>';
                            echo "No results found.";
                        }
                    }
                    ?>  
                </div>
                
            </div>

                


        
    </body>
</html> 