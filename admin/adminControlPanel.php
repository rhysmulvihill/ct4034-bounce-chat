<?php
    session_start();
    if (!isset($_SESSION["adminId"])) {
        header("location: ../admin/adminlogin.php");
        exit;
    }

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>BounceChat Admin</title>
        <link rel="stylesheet" href="../css/styles.css">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/xicon" href="../img/favicon.ico">
        <style>


            #deleteUserButton, #searchPostButton  {
                all: revert !important;
                background-color: #4267B2 !important;
                color: white !important;
                border: none !important;
                border-radius: 4px !important;
                padding: 5px 5px !important;
                width: 100% !important;
                cursor: pointer !important;
                margin-bottom: 5px !important;
            }

            #deleteReportButton {
                all: revert !important;
                background-color: #4267B2 !important;
                color: white !important;
                border: none !important;
                border-radius: 4px !important;
                padding: 5px 5px !important;
                width: 100% !important;
                cursor: pointer !important;
                margin-bottom: 5px !important;
            }

            .postOptions {
                margin-bottom: 5px;
                border-radius: 4px;
                width: 100%;
            }

            #dateSearchButton {
                all: revert !important;
                background-color: #4267B2 !important;
                color: white !important;
                border: none !important;
                border-radius: 4px !important;
                padding: 5px 5px !important;
                cursor: pointer !important;
            }

            #actionButtons {
                all: revert !important;
                background-color: #4267B2 !important;
                color: white !important;
                border: none !important;
                border-radius: 4px !important;
                padding: 5px 5px !important;
                cursor: pointer !important;
                margin-bottom: 5px !important;
            }

            #greenReport {
                color: white;
                background-color: green;
                margin-bottom: 5px;
                padding: 2px 2px;
                width: 180px;
            }

            #redReport {
                color: white;
                background-color: red;
                margin-bottom: 5px;
                padding: 2px 2px;
                width: 180px;
            }



        </style>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
        
    </head>

    <body>
        <!--Navbar-->
        <div class="topnav" id="myTopnav">
            <!--PHP code which makes navigation and pages only visible to logged in users-->
            <?php
                if (isset($_SESSION["adminId"])) {
                    echo '<a href="../admin/adminControlPanel.php" class="homeleft">Control Panel</a>';
                    echo '<a href="../includes/logout.inc.php">Logout</a>';                   
                    echo '<a href="javascript:void(0);" class="icon" onclick="myFunction()">&#9776;</a>';
                }
            ?>  
        </div>
        <!--Toggle between adding and removing the "responsive" class to topnav when the user clicks on the icon-->
        <script src="../javascript/js.js"> </script>



        <div class="post_new">        
            <h2 style="text-align: center;">Administrator Control Panel</h2>

            <div class="post_box">
                <h1>Useful Information</h1>
                <h4>Manage users</h4>
                <ol>
                <li>View all users signed up to bouncechat.</li>
                <li>Delete any user.</li>
                <li>Unsuspend a user.</li>
                <li>Users highlighted in red are suspended.</li>
                <li>To suspend a user, a report must be made on them. Suspension of a user can be done in the "Manage Reports" section.</li>
                </ol>

                <h4>View and manage posts</h4>
                <ol>
                <li>Here you can search for any post or view all posts made on bouncechat.</li>
                <li>See all posts from a specific user.</li>
                <li>Search to find posts between specific dates.</li>
                </ol>

                <h4>Manage reports made by users</h4>
                <ol>
                <li>This section allows you to view all reports made by users.</li>
                <li>Highlighted in green are completed, in red, ongoining.</li>
                <li>Admins can delete a report completely.</li>
                <li>Admins can finalise a report. This means to close the report but keep the record. This will turn the report green.</li>
                <li>Admins can click on "More Actions" to go further.</li>
                <li>Clicking "More Actions" allows an admin to suspend a user for 30 days or request identity documents.</li>
                </ol>

                <h4>Manage and approve document requests</h4>
                <ol>
                <li>After requesting documents, ongoing requests will show up here.</li>
                <li>Users highlighted in red are suspended.</li>
                <li>To view the identity document the user has uploaded, click "View Upload".</li>
                <li>Here you can download the image of the passport and compare it to the information they provided. This information will be displayed.</li>
                <li>A button allows an admin to approve the document and remove the request from the users account.</li>
                </ol>

                <h4>User account access</h4>
                <ol>
                    <li>Any user with the columns "suspended" and "documentRequest" set to 0, have FULL access to bouncechat.</li>
                    <li>Any user with the columns "suspended" set to 1 and "documentRequest" set to 0 are SUSPENDED from bouncechat (until 30 days have passed).</li>
                    <li>Any user with the columns "suspended" set to 0 and "documentRequest" set to 1 MUST UPLOAD DOCUMENTS, and do not have access to their account until these documents are approved by an admin.</li>
                    <li>Any user with the columns "suspended" set to 1 and "documentRequest" set to 1 are SUSPENDED from bouncechat (until 30 days have passed) and MUST UPLOAD DOCUMENTS.</li>
                </ol>
            </div>
            <br>


            <!-- Admins can use this section to delete users. -->
            <div class="post_box">
                <h3>Manage users</h3>

                <?php
                require_once '../includes/dbh.inc.php';
                $sql1 = "SELECT * FROM users;";
                if ($result=mysqli_query($conn, $sql1)) {
                    $userCount = mysqli_num_rows($result);
                    printf("Bouncechat users: %d\n", $userCount);
                    mysqli_free_result($result);
                }
                ?>
                <br>
                

                
                <form id="userSearchReport" style="display: block;" action="#" method="post">
                    <input type="text" name="searchUserQuery" placeholder="Search for a user..."><br>
                    <button id="actionButtons" name="searchUser" type="submit">Search</button>  
                </form>

                <em style="font-size: smaller;">To display all users, click the search button without inputting anything into the input field above.</em>
                

                


                <?php
                if (isset($_POST['searchUser'])) { // if the search button is clicked

                
                    //retrieve search query from the user
                    $search_query = $_POST['searchUserQuery'];
                
                    require_once '../includes/dbh.inc.php';

                
                    //execute SQL query to search for user information
                    $sql2 = "SELECT * FROM users WHERE (usersFirstName LIKE '%$search_query%' OR usersLastName " .
                    "LIKE '%$search_query%' OR usersUid LIKE '%$search_query%');";
                    $result2 = mysqli_query($conn, $sql2);

                
                    //check if there are any results
                    if (mysqli_num_rows($result2) > 0) {
                        
                        //display the search results in a table
                        echo '<div style="overflow-x:auto">';
                        echo '<table id="reportUserTable" style="width: 100%;margin-top: 20px; background-color: white; font-size: small; ">';
                        echo 
                        '<tr>
                            <th>usersId</th>
                            <th>usersFirstName</th>
                            <th>usersLastName</th>
                            <th>usersUid</th>
                            <th>usersEmail</th>
                            <th>suspended</th>
                            <th>documentRequest</th>
                            <th>Manage</th>
                        </tr>';
                        while($row2 = mysqli_fetch_assoc($result2)) {
                            echo '<tr style="background-color: '. ($row2['suspended'] == 1 ? "#FF8181" : "white") .'">';
                            echo '<td>' . $row2['usersId'] . '</td>';
                            echo '<td>' . $row2['usersFirstName'] . '</td>';
                            echo '<td>' . $row2['usersLastName'] . '</td>';
                            echo '<td>' . $row2['usersUid'] . '</td>';
                            echo '<td>' . $row2['usersEmail'] . '</td>';
                            echo '<td>' . $row2['suspended'] . '</td>';
                            echo '<td>' . $row2['documentRequest'] . '</td>';
                            echo '<td>';
                            echo '<form action="adminControlPanel.php" method="POST">';
                            echo '<input type="text" name="user" style="display: none;" value="' . $row2['usersId'] . '">';
                            echo '<input id="deleteUserButton" style="width: 100%;" type="submit" name="deleteuser" value="Delete">';
                            echo '<input id="deleteUserButton" style="width: 100%;" type="submit" name="unsuspend" value="Unsuspend">';
                            echo '</form>';
                            echo '</td>';
                            echo '</tr>';
                        }
                        echo '</table>';
                        echo '</div>';
                        echo '<br>';

                        

                    } else {
                        echo "No results found.";
                    }
                }


                // If the user clicks delete user, execute code below to delete user
                if (isset($_POST['deleteuser'])) {
                    $userDelete = $_POST['user'];
                    
                    require_once '../includes/dbh.inc.php';
                    $deleteQuery = "DELETE FROM users WHERE usersId = '$userDelete'";
                    $deleteResult = mysqli_query($conn, $deleteQuery);
                    echo '<script>';
                    echo 'alert("User deleted successfully")';
                    echo '</script>';
                }

                if (isset($_POST['unsuspend'])) {
                    $unsuspend = $_POST['user'];
                    
                    require_once '../includes/dbh.inc.php';
                    $unsuspendQuery = "UPDATE users SET suspended = '0' WHERE usersId = '$unsuspend'";
                    $unsuspendQueryResult = mysqli_query($conn, $unsuspendQuery);
                    echo '<script>';
                    echo 'alert("User has been unsuspended!")';
                    echo '</script>';
                }
                
                ?>

            </div>
            <br>    



            <!-- Admins can use this section to view user posts -->
            <div class="post_box">
                <h3>View and manage posts</h3>

                <?php
                require_once '../includes/dbh.inc.php';
                $sql1 = "SELECT * FROM posts;";
                if ($result=mysqli_query($conn, $sql1)) {
                    $userCount = mysqli_num_rows($result);
                    printf("Bouncechat posts: %d\n", $userCount);
                    mysqli_free_result($result);
                }
                ?>
                <br>
                

                <form id="userSearchPost" style="display: block;" action="#" method="post">
                    <input type="text" name="searchPostQuery" placeholder="Search for a post..."><br>
                    <button id="actionButtons" name="searchPost" type="submit">Search</button>  
                </form>

                <em style="font-size: smaller;">To display all posts, click the search button without inputting anything into the input field above.</em>
                


                


                <?php
                if (isset($_POST['searchPost'])) { // if the search button is clicked

                
                    //retrieve search query from the user
                    $search_postquery = $_POST['searchPostQuery'];
                
                    require_once '../includes/dbh.inc.php';

                
                    //execute SQL query to search for user information
                    $sql3 = "SELECT * FROM posts WHERE (postId LIKE '%$search_postquery%' OR usersId " .
                    "LIKE '%$search_postquery%' OR post LIKE '%$search_postquery%' OR date LIKE '%$search_postquery%') ORDER BY date DESC;";
                    $result3 = mysqli_query($conn, $sql3);

                
                    //check if there are any results
                    if (mysqli_num_rows($result3) > 0) {
                        
                        //display the search results in a table
                        echo '<div style="overflow-x:auto">';
                        echo '<table id="reportPostTable" style="width: 100%;margin-top: 20px; background-color: white; font-size: small;">';
                        echo 
                        '<tr>
                            <th>Post ID</th>
                            <th>User ID</th>
                            <th>Text</th>
                            <th>Image</th>
                            <th>Latitude</th>
                            <th>Longitude</th>
                            <th>Date</th>
                            <th>Comments</th>
                            <th>Likes</th>
                            <th>Manage</th>
                        </tr>';
                        while($row3 = mysqli_fetch_assoc($result3)) {
                            echo '<tr>';
                            echo '<td>' . $row3['postId'] . '</td>';
                            echo '<td>' . $row3['usersId'] . '</td>';
                            echo '<td>' . $row3['post'] . '</td>';
                            echo '<td>' . $row3['image'] . '</td>';
                            echo '<td>' . $row3['latitude'] . '</td>';
                            echo '<td>' . $row3['longitude'] . '</td>';
                            echo '<td>' . $row3['date'] . '</td>';
                            echo '<td>' . $row3['comments'] . '</td>';
                            echo '<td>' . $row3['likes'] . '</td>';
                            echo '<td>';

                            echo '<form action="adminControlPanel.php" method="POST">';
                            echo '<input type="text" name="postUser" style="display: none;" value="' . $row3['usersId'] . '">';
                            echo '<input id="searchPostButton" style="width: 100%;" type="submit" name="viewUserPosts" value="See all posts from this user">';
                            echo '</form>';

                            echo '</td>';
                            echo '</tr>';
                        }
                        echo '</table>';
                        echo '</div>';
                        echo '<br>';

                        

                    } else {
                        echo "No results found.";
                    }
                }



                if (isset($_POST['viewUserPosts'])) {
                    $postUser = $_POST['postUser'];
                    ?>
                    <script type="text/javascript">document.getElementById('reportPostTable').style.display = 'none';</script>
                    <?php
                    require_once '../includes/dbh.inc.php';
                    $sql4 = "SELECT * FROM posts WHERE usersId = '$postUser';";
                    $result4 = mysqli_query($conn, $sql4);

                    echo '<br>';
                    echo '<br>';
                    echo '<i style="font-size: smaller;">Search for posts within a specific date</i>';
                    
                    echo '<form action="" method="POST">';
                    echo '<input type="text" name="userForDateSearch" style="display: none;" value="' . $postUser . '">';
                    echo '<input type="date" name="startdate" placeholder="Start Date">';
                    echo '<input type="date" name="enddate" placeholder="End Date">';
                    echo '<br>';
                    echo '<br>';
                    echo '<input id="dateSearchButton" type="submit" name="dateSubmit" value="Search between these dates">';
                    echo '</form>';

                    echo '<div style="overflow-x:auto">';
                    echo '<table id="userPostsSpecific" style="width: 100%;margin-top: 20px; background-color: white; font-size: small;">';
                    echo 
                    '<tr>
                        <th>Post ID</th>
                        <th>User ID</th>
                        <th>Text</th>
                        <th>Image</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Date</th>
                        <th>Comments</th>
                        <th>Likes</th>
                    </tr>';
                    while($row4 = mysqli_fetch_assoc($result4)) {
                        echo '<tr>';
                        echo '<td>' . $row4['postId'] . '</td>';
                        echo '<td>' . $row4['usersId'] . '</td>';
                        echo '<td>' . $row4['post'] . '</td>';
                        echo '<td>' . $row4['image'] . '</td>';
                        echo '<td>' . $row4['latitude'] . '</td>';
                        echo '<td>' . $row4['longitude'] . '</td>';
                        echo '<td>' . $row4['date'] . '</td>';
                        echo '<td>' . $row4['comments'] . '</td>';
                        echo '<td>' . $row4['likes'] . '</td>';
                        echo '</tr>';
                    }
                    echo '</table>';
                    echo '</div>';
                    echo '<br>';
                }


                if (isset($_POST['dateSubmit'])) {
                    ?>
                    <script type="text/javascript">document.getElementById('userPostsSpecific').style.display = 'none';</script>
                    <?php
                    $postUser = $_POST['userForDateSearch'];
                    require_once '../includes/dbh.inc.php';
                    $startDate = $_POST['startdate'];
                    $endDate = $_POST['enddate'];

                    $sql5 = "SELECT * FROM posts WHERE (date BETWEEN '$startDate' AND '$endDate') AND usersId = '$postUser';";
                    $result5 = mysqli_query($conn, $sql5);

                    echo '<div style="overflow-x:auto">';
                    echo '<table id="userPostBetweenDates" style="width: 100%;margin-top: 20px; background-color: white; font-size: small;">';
                    echo 
                    '<tr>
                        <th>Post ID</th>
                        <th>User ID</th>
                        <th>Text</th>
                        <th>Image</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Date</th>
                        <th>Comments</th>
                        <th>Likes</th>
                    </tr>';
                    while($row5 = mysqli_fetch_assoc($result5)) {
                        echo '<tr>';
                        echo '<td>' . $row5['postId'] . '</td>';
                        echo '<td>' . $row5['usersId'] . '</td>';
                        echo '<td>' . $row5['post'] . '</td>';
                        echo '<td>' . $row5['image'] . '</td>';
                        echo '<td>' . $row5['latitude'] . '</td>';
                        echo '<td>' . $row5['longitude'] . '</td>';
                        echo '<td>' . $row5['date'] . '</td>';
                        echo '<td>' . $row5['comments'] . '</td>';
                        echo '<td>' . $row5['likes'] . '</td>';
                        echo '</tr>';
                    }
                    echo '</table>';
                    echo '</div>';
                    echo '<br>';
                }

                
                ?>

            </div>
            <br>


            <div class="post_box">
                <h3>Manage reports made by users</h3>

                <?php
                require_once '../includes/dbh.inc.php';
                $sql6 = "SELECT * FROM reports;";
                if ($result=mysqli_query($conn, $sql6)) {
                    $userCount = mysqli_num_rows($result);
                    printf("Bouncechat reports: %d\n", $userCount);
                    mysqli_free_result($result);
                }
                ?>
                <br>
                

                
                <form id="userSearchReport" style="display: block;" action="#" method="post">
                    <input type="text" name="searchReportQuery" placeholder="Search for a report..."><br>
                    <button id="actionButtons" name="searchReport" type="submit">Search</button>  
                </form>

                <em style="font-size: smaller;">To display all reports, click the search button without inputting anything into the input field above.</em>

                


                <?php
                if (isset($_POST['searchReport'])) { // if the search button is clicked

                
                    //retrieve search query from the user
                    $search_query = $_POST['searchReportQuery'];
                
                    require_once '../includes/dbh.inc.php';

                
                    //execute SQL query to search for user information
                    $sql7 = "SELECT * FROM reports WHERE (reportId LIKE '%$search_query%' OR reporterId
                    LIKE '%$search_query%' OR reportedId LIKE '%$search_query%' OR subject LIKE '%$search_query%' OR message LIKE '%$search_query%' OR date LIKE '%$search_query%'
                    OR status LIKE '%$search_query%') ORDER BY status DESC, date DESC;";
                    $result7 = mysqli_query($conn, $sql7);

                
                    //check if there are any results
                    if (mysqli_num_rows($result7) > 0) {
                        echo '<div style="overflow-x:auto">';

                        echo '<h4>Report colour key:</h4>';
                        echo '<div id="greenReport">Report has been closed</div>';
                        echo '<div id="redReport">Report is still active</div>';


                        echo '<table id="userReportTable" style="width: 100%;margin-top: 20px; background-color: white; font-size: small; ">';
                        echo 
                        '<tr>
                            <th>Report ID</th>
                            <th>Reporter Id</th>
                            <th>Reported Id</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Screenshot</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>StatusBoolean</th>
                            <th>Options</th>
                        </tr>';
                        while($row6 = mysqli_fetch_assoc($result7)) {
                            // set row color based on statusBoolean value
                            $rowColor = ($row6['statusBoolean'] == 0) ? '#9EFF7E' : '#FF7E7E';
                            echo '<tr style="background-color: ' . $rowColor . ';">';
                            echo '<td>' . $row6['reportId'] . '</td>';
                            echo '<td>' . $row6['reporterId'] . '</td>';
                            echo '<td>' . $row6['reportedId'] . '</td>';
                            echo '<td>' . $row6['subject'] . '</td>';
                            echo '<td>' . $row6['message'] . '</td>';
                            echo '<td>';
                            if ($row6['screenshot'] != NULL) {
                                echo '<a href="' . $row6['screenshot'] . '" download="screenshot_image.jpg">Download</a>';
                            }
                            echo '</td>';
                            echo '<td>' . $row6['date'] . '</td>';
                            echo '<td>' . $row6['status'] . '</td>';
                            echo '<td>' . $row6['statusBoolean'] . '</td>';
                            echo '<td>';
                            echo '<form action="adminControlPanel.php" method="POST">';
                            echo '<input type="text" name="reporteduser" style="display: none;" value="' . $row6['reportedId'] . '">';
                            echo '<input type="text" name="reporter" style="display: none;" value="' . $row6['reporterId'] . '">';
                            echo '<input type="text" name="reportid" style="display: none;" value="' . $row6['reportId'] . '">';
                            echo '<input id="deleteReportButton" style="width: 100%;" type="submit" name="deleteReport" value="Delete Report">';
                            echo '<input id="deleteReportButton" style="width: 100%;" type="submit" name="finaliseReport" value="Finalise">';
                            echo '<input id="deleteReportButton" style="width: 100%;" type="submit" name="action" value="More Actions">';
                            echo '</form>';
                            echo '</td>';
                            echo '</tr>';
                        }
                        echo '</table>';
                        echo '</div>';
                        echo '<br>';
                    } else {
                        echo "No results found.";
                    }
                    
                }


                // If the user clicks delete report, execute code below to delete report
                if (isset($_POST['deleteReport'])) {
                    $reportId = $_POST['reportid'];
                    
                    require_once '../includes/dbh.inc.php';
                    $deleteQuery = "DELETE FROM reports WHERE reportId = '$reportId'";
                    $deleteResult = mysqli_query($conn, $deleteQuery);
                    echo '<script>';
                    echo 'alert("Report deleted successfully")';
                    echo '</script>';
                }
                
                // If the user clicks "Finalise", update the "status" column from "Pending" to "Closed".
                if (isset($_POST['finaliseReport'])) {
                    $reportId = $_POST['reportid'];
                    
                    require_once '../includes/dbh.inc.php';
                    $updateQuery = "UPDATE reports SET status = 'Closed', statusBoolean = '0' WHERE reportId = '$reportId'";
                    $updateResult = mysqli_query($conn, $updateQuery);
                    echo '<script>';
                    echo 'alert("Report has been closed.")';
                    echo '</script>';
                }


                // If the user clicks "More Actions", display the report, and a list of buttons on what action to take next.
                if (isset($_POST['action'])) {
                    $reportId = $_POST['reportid'];
                    $reported = $_POST['reporteduser'];
                    $reporter = $_POST['reporter'];
                    
                    require_once '../includes/dbh.inc.php';
                    $actions = "SELECT * FROM reports WHERE reportId = '$reportId';";
                    $actionsResult = mysqli_query($conn, $actions);

                    echo '<div style="overflow-x:auto">';
                    echo '<table id="takeActionReport" style="width: 100%;margin-top: 20px; background-color: white; font-size: small; ">';
                    echo 
                    '<tr>
                        <th>Report ID</th>
                        <th>Reporter Id</th>
                        <th>Reported Id</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Screenshot</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>StatusBoolean</th>
                    </tr>';
                    while($row7 = mysqli_fetch_assoc($actionsResult)) {
                        $rowColor = ($row7['statusBoolean'] == 0) ? '#9EFF7E' : '#FF7E7E';
                        echo '<tr style="background-color: ' . $rowColor . ';">';
                        echo '<td>' . $row7['reportId'] . '</td>';
                        echo '<td>' . $row7['reporterId'] . '</td>';
                        echo '<td>' . $row7['reportedId'] . '</td>';
                        echo '<td>' . $row7['subject'] . '</td>';
                        echo '<td>' . $row7['message'] . '</td>';
                        echo '<td>';
                        if ($row7['screenshot'] != NULL) {
                            echo '<a href="' . $row7['screenshot'] . '" download="screenshot_image.jpg">Download</a>';
                        }
                        echo '</td>';
                        echo '<td>' . $row7['date'] . '</td>';
                        echo '<td>' . $row7['status'] . '</td>';
                        echo '<td>' . $row7['statusBoolean'] . '</td>';
                        echo '</tr>';
                    }
                    echo '</table>';
                    echo '</div>';
                    echo '<br>';

                    // Display list of options for the Admin to take
                    echo '<h3>Take action on user ' . $reported . '</h3>';
                    echo '<form action="" method="post">';

                    echo '<input type="text" name="reporteduser" style="display: none;" value="' . $reported . '">';

                    echo '<input id="actionButtons" type="submit" name="suspendUser" value="Suspend user for 30 days">';
                    echo '<br>';
                    echo '<input id="actionButtons" type="submit" name="identityDocuments" value="Request identity documents">';

                    echo '</form>';

                    
                }

                // If the user clicks Suspend User, add a 1 to the suspeneded column in the users table which should help us later. 
                // Adding a 1, means we can determine if a user is suspended or not, and disallow any users to sign in if their suspended column has a value of 1.
                if (isset($_POST['suspendUser'])) {
                    $reported = $_POST['reporteduser'];
                    
                    require_once '../includes/dbh.inc.php';
                    
                    // Add 30 days to the current date
                    $suspendedUntil = date('Y-m-d', strtotime('+30 days'));
                    
                    // Update the users table with the suspended status and date
                    $suspendUser = "UPDATE users SET suspended = 1, suspendedUntil = '$suspendedUntil' WHERE usersId = '$reported';";
                    $suspendResult = mysqli_query($conn, $suspendUser);

                    // Event has been created in phpmyadmin. Everyday it checks if any users are suspended and will unsuspend them if the suspend until date has passed.
                    
                    echo '<script>';
                    echo 'alert("User has been suspended until '.$suspendedUntil.'!")';
                    echo '</script>';

                }


                // If the admin decides to ask for identity documents from the user, this will update the value of the column "documentRequest" in the users table to 1.
                // I will add a conditional IF statement in the login function on the functions.inc.php page which will redirect users to a page where they can do this.
                if (isset($_POST['identityDocuments'])) {
                    $reported = $_POST['reporteduser'];
                    
                    require_once '../includes/dbh.inc.php';
                
                    
                    $requestDocs = "UPDATE users SET documentRequest = 1 WHERE usersId = '$reported';";
                    $docsResult = mysqli_query($conn, $requestDocs);
                    
                    echo '<script>';
                    echo 'alert("User will no longer be able to login until documents have been approved.")';
                    echo '</script>';

                }
            
                ?>

            </div>
            <br>

            
            <div class="post_box">
                <h3>Manage and approve document requests</h3>

                <?php
                require_once '../includes/dbh.inc.php';
                $sql8 = "SELECT * FROM users WHERE documentRequest = 1;";
                if ($result8=mysqli_query($conn, $sql8)) {
                    $userCount = mysqli_num_rows($result8);
                    printf("Identity document requests open: %d\n", $userCount);
                    mysqli_free_result($result8);
                }
                
                
                
            
                require_once '../includes/dbh.inc.php';

            
                //execute SQL query to display users with value 1 in documentRequest
                $sql2 = "SELECT * FROM users WHERE documentRequest = 1;";
                $result2 = mysqli_query($conn, $sql2);

            
                //check if there are any results
                if (mysqli_num_rows($result2) > 0) {
                    
                    //display the search results in a table
                    echo '<div style="overflow-x:auto">';
                    echo '<table id="documentRequestTable" style="width: 100%;margin-top: 20px; background-color: white; font-size: small; ">';
                    echo 
                    '<tr>
                        <th>usersId</th>
                        <th>usersFirstName</th>
                        <th>usersLastName</th>
                        <th>usersUid</th>
                        <th>usersEmail</th>
                        <th>suspended</th>
                        <th>documentRequest</th>
                        <th>Manage</th>
                    </tr>';
                    while($row2 = mysqli_fetch_assoc($result2)) {
                        echo '<tr style="background-color: '. ($row2['suspended'] == 1 ? "#FF8181" : "white") .'">';
                        echo '<td>' . $row2['usersId'] . '</td>';
                        echo '<td>' . $row2['usersFirstName'] . '</td>';
                        echo '<td>' . $row2['usersLastName'] . '</td>';
                        echo '<td>' . $row2['usersUid'] . '</td>';
                        echo '<td>' . $row2['usersEmail'] . '</td>';
                        echo '<td>' . $row2['suspended'] . '</td>';
                        echo '<td>' . $row2['documentRequest'] . '</td>';
                        echo '<td>';
                        echo '<form action="adminControlPanel.php" method="POST">';
                        echo '<input type="text" name="user" style="display: none;" value="' . $row2['usersId'] . '">';
                        echo '<input id="deleteUserButton" style="width: 100%;" type="submit" name="viewUpload" value="View Upload">';
                        echo '</form>';
                        echo '</td>';
                        echo '</tr>';
                    }
                    echo '</table>';
                    echo '</div>';
                    echo '<br>';

                    

                } else {
                    echo "No results found.";
                }
            


                // If the user clicks delete user, execute code below to delete user
                if (isset($_POST['viewUpload'])) {
                    $usersId = $_POST['user'];
                    ?>
                    <script type="text/javascript">document.getElementById('documentRequestTable').style.display = 'none';</script>
                    <?php

                    require_once '../includes/dbh.inc.php';

                                
                    //execute SQL query to display users with value 1 in documentRequest
                    $sql2 = "SELECT * FROM users WHERE documentRequest = 1 AND usersId = '$usersId';";
                    $result2 = mysqli_query($conn, $sql2);


                    //check if there are any results
                    if (mysqli_num_rows($result2) > 0) {
                        
                        //display the search results in a table
                        echo '<div style="overflow-x:auto">';
                        echo '<table id="documentRequestTable" style="width: 100%;margin-top: 20px; background-color: white; font-size: small; ">';
                        echo 
                        '<tr>
                            <th>usersId</th>
                            <th>usersFirstName</th>
                            <th>usersLastName</th>
                            <th>usersUid</th>
                            <th>usersEmail</th>
                            <th>documentRequest</th>
                        </tr>';
                        while($row2 = mysqli_fetch_assoc($result2)) {
                            echo '<tr style="background-color: '. ($row2['suspended'] == 1 ? "#FF8181" : "white") .'">';
                            echo '<td>' . $row2['usersId'] . '</td>';
                            echo '<td>' . $row2['usersFirstName'] . '</td>';
                            echo '<td>' . $row2['usersLastName'] . '</td>';
                            echo '<td>' . $row2['usersUid'] . '</td>';
                            echo '<td>' . $row2['usersEmail'] . '</td>';
                            echo '<td>' . $row2['documentRequest'] . '</td>';
                            echo '</tr>';
                        }
                        echo '</table>';
                        echo '</div>';
                        echo '<br>';

                        

                    } else {
                        echo "No results found.";
                    }

                    require_once '../includes/dbh.inc.php';
                    $sql9 = "SELECT p.*, u.* FROM passport AS p LEFT JOIN users AS u ON p.usersId = u.usersId WHERE p.usersId = '$usersId'";
                    $passportResult = mysqli_query($conn, $sql9);

                    //check if there are any results
                    if (mysqli_num_rows($passportResult) > 0) {
                        
                        //display the results in a table
                        echo '<div style="overflow-x:auto">';
                        echo '<table id="documentRequestTable" style="width: 100%;margin-top: 20px; background-color: white; font-size: small; ">';
                        echo 
                        '<tr>
                            <th>Upload ID</th>
                            <th>Users ID</th>
                            <th>Passport</th>
                            <th>First Name</th>
                            <th>Middle Name</th>
                            <th>Last Name</th>
                            <th>Sex / Gender</th>
                            <th>Date of Birth</th>
                            <th>Passport Issued</th>
                            <th>Passport Expiry</th>
                            <th>Passport Number</th>
                            <th>Nationality</th>
                            <th>City of Birth</th>
                            <th>Country</th>
                        </tr>';
                        while($row8 = mysqli_fetch_assoc($passportResult)) {
                            echo '<tr>';
                            echo '<td>' . $row8['uploadId'] . '</td>';
                            echo '<td>' . $row8['usersId'] . '</td>';
                            echo '<td>';
                            echo '<a href="' . $row8['passport'] . '" download="passport_image.jpg">Download</a>';
                            echo '</td>';
                            echo '</td>';
                            echo '<td>' . $row8['firstName'] . '</td>';
                            echo '<td>' . $row8['middleName'] . '</td>';
                            echo '<td>' . $row8['lastName'] . '</td>';
                            echo '<td>' . $row8['sex'] . '</td>';
                            echo '<td>' . $row8['dateOfBirth'] . '</td>';
                            echo '<td>' . $row8['passportIssued'] . '</td>';
                            echo '<td>' . $row8['passportExpiry'] . '</td>';
                            echo '<td>' . $row8['passportNumber'] . '</td>';
                            echo '<td>' . $row8['nationality'] . '</td>';
                            echo '<td>' . $row8['cityOfBirth'] . '</td>';
                            echo '<td>' . $row8['country'] . '</td>';
                            echo '</tr>';
                        }
                        echo '</table>';
                        echo '</div>';
                        echo '<br>';

                    } else {
                        echo "No passport data found.";
                    }

                    echo '<h3>Take action on user ' . $usersId . '</h3>';
                    echo '<form action="adminControlPanel.php" method="post">';

                    echo '<input type="text" name="passportUser" style="display: none;" value="' . $usersId . '">';

                    echo '<input id="actionButtons" type="submit" name="removeRequest" value="Approve and remove the document request from the users account">';

                    echo '</form>';

                    


                }
                if (isset($_POST['removeRequest'])) {
                    $passportUser = $_POST['passportUser'];
                    
                    require_once '../includes/dbh.inc.php';
                
                    
                    $removeDocRequest = "UPDATE users SET documentRequest = '0' WHERE usersId = '$passportUser';";
                    $docsResult = mysqli_query($conn, $removeDocRequest);
                    
                    echo '<script>';
                    echo 'alert("Document request has been set to 0. User can log in if they are not suspended.")';
                    echo '</script>';

                }
                
                ?>

            </div>
            <br>    




        </div>
    </body>
</html>  