<?php

session_start();

if (isset($_POST["unblock"])) {
    
    $friendId = $_POST['blockedUserId'];
    $usersId = $_SESSION['userid'];

    require_once 'dbh.inc.php';
    require_once 'functions.inc.php';

    $sql = "DELETE FROM block WHERE toUserId = '$friendId' AND fromUserId = '$usersId';";
    $result = mysqli_query($conn, $sql);

    header("Location: ../users/privatemessage.php?error=userUnblocked");
    exit();



}   else {
    header("location: ../users/privatemessage.php");
    exit();
}

?>