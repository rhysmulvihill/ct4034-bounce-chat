<?php
session_start();

if (isset($_POST["submit"])) {
    $usersid = $_SESSION['userid'];
    $toUsersId = $_POST['toUsersId'];
    $message = $_POST['message'];
   
    
    require_once 'dbh.inc.php';
    require_once 'functions.inc.php';


    $sql = "INSERT INTO messages (fromUsersId, toUsersId, message) VALUES ('$usersid', '$toUsersId', '$message');";
    mysqli_query($conn, $sql);

    

    header("Location: ../users/privatemessage.php?error=none");
    exit();
} else {
    header("Location: ../users/privatemessage.php");
    exit();
}