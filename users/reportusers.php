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

        <!-- Posts area -->
        <div class="post_new">
            <h2 style="text-align:center;">Report a User</h2>

            <div class="post_box">

                <form id="userSearchReport" style="display: block;" action="#" method="post">
                    <input type="text" name="searchUserQuery" placeholder="Search for a user..." required><br>
                    <button style="width: 20%;" name="searchUser" type="submit">Search</button>  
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
                        echo '<table id="reportUserTable" style="margin-top: 20px; background-color: white;">';
                        echo 
                        '<tr>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>User ID</th>
                            <th>Select</th>
                        </tr>';
                        while($row2 = mysqli_fetch_assoc($result2)) {
                            echo '<tr>';
                            echo '<td>' . $row2['usersFirstName'] . '</td>';
                            echo '<td>' . $row2['usersLastName'] . '</td>';
                            echo '<td>' . $row2['usersUid'] . '</td>';
                            echo '<td>';
                            echo '<form action="reportusers.php" method="POST">';
                            echo '<input type="text" name="reportedUser" style="display: none;" value="' . $row2['usersUid'] . '">';
                            echo '<input style="width: 100%;" type="submit" name="fsubmit" value="Select User">';
                            echo '</form>';
                            echo '</td>';
                            echo '</tr>';
                        }
                        echo '</table>';
                        echo '<br>';

                        

                    } else {
                        echo "No results found.";
                    }
                }
                
                // If user clicks fsubmit, display the form where user can make the report.
                if (isset($_POST['fsubmit'])) {
                $reportedUser = $_POST['reportedUser'];
                ?>
                <script type="text/javascript">document.getElementById('userSearchReport').style.display = 'none';</script>
                <?php
                echo '<form action="../includes/report.inc.php" method="POST" enctype="multipart/form-data">';
                echo '<strong style="padding-left: 5px;">Reporting: </strong><span>' . $reportedUser . '</span>';
                echo '<input style="display: none;" type="text" name="reportingUser" placeholder="' . $reportedUser . '" value="' . $reportedUser . '">';
                echo '<input type="text" name="subject" placeholder="Subject..." required><br>';
                echo '<input id="reportmsg" type="text" name="message" placeholder="Provide as much information as possible about this report..." required></input>';
                echo '<em>Provide screenshots if necessary: </em>';
                echo '<input name="img" type="file" id="image_button">';
                echo '<button id="post_button" type="submit" name="report">Send Report</button>';
                echo '</form>';
                }
                ?>
            </div>
            <?php

                if (isset($_GET["error"])) {
                    if ($_GET["error"] == "none") {
                        echo "<p class=\"successopp\">Your report has been successful and will be reviewed as soon as possible, details are available below.</p>";
                    }
                }
            ?>


            <?php
            require_once '../includes/dbh.inc.php';
            $usersId = $_SESSION["userid"];
            //execute SQL query to search for reports made by the user
            $sql3 = "SELECT r.*, u.usersFirstName, u.usersId, u.usersLastName FROM reports AS r LEFT JOIN users AS u ON reportedId=usersId
            WHERE reporterId = '$usersId' ORDER BY r.date DESC, r.status DESC";
            $result3 = mysqli_query($conn, $sql3);
            ?>
            
            <?php
            //check if there are any reports
            if (mysqli_num_rows($result3) > 0) {
                        
                //display the search results in a table
                echo '<table style="font-size: smaller; text-align: left; margin-top: 20px; background-color: white; width: 100%;">';
                echo 
                '<tr>
                    <th>ReportID</th>
                    <th>User Reported</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Date and Time of Report</th>
                    <th>Status</th>
                </tr>';
                while($row3 = mysqli_fetch_assoc($result3)) {
                    echo '<tr style="background-color: '. ($row3['status'] == 'Pending' ? "#FF8181" : "white") .'">';
                    echo '<td>' . $row3['reportId'] . '</td>';
                    echo '<td>' . $row3['usersFirstName'] . " " . $row3['usersLastName'] . '</td>';
                    echo '<td>' . $row3['subject'] . '</td>';
                    echo '<td>' . $row3['message'] . '</td>';
                    echo '<td>' . $row3['date'] . '</td>';
                    echo '<td>' . $row3['status'] . '</td>';
                    echo '</tr>';
                }
                echo '</table>';
                echo '<br>';

                

            } else {
                echo '<br>';
                echo "No reports found.";
            }
            ?>

              
                
                
            
        </div>
    </body>
</html> 