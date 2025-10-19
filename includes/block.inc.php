<?php

session_start();

if (isset($_POST["blockButton"])) {
    
    $friendId = $_POST['friendID'];
    $usersId = $_SESSION['userid'];

    require_once 'dbh.inc.php';
    require_once 'functions.inc.php';

    $sql = "INSERT INTO block (toUserId, fromUserId) VALUES ($friendId, $usersId);";
    $result = mysqli_query($conn, $sql);

    header("Location: ../users/privatemessage.php?error=userBlocked");
    exit();



}   else {
    header("location: ../users/privatemessage.php");
    exit();
}

?>