<?php
session_start();

if (isset($_POST['fsubmit'])) {
    $senderId = $_SESSION["userid"];
    $friendId = $_GET['usersId'];

    require_once 'dbh.inc.php';
    require_once 'functions.inc.php';

    // Check if the friendship already exists
    $sql = "SELECT * FROM friends WHERE usersId='$senderId' AND friendId='$friendId';";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // Friendship already exists, redirect with error message
        header("Location: ../users/friendspage.php?error=alreadyfriends");
        exit();
    } else {
        // Friendship does not exist, add it to the database
        $sql = "INSERT INTO friends (usersId, friendId) VALUES ('$senderId', '$friendId');";
        mysqli_query($conn, $sql);
        header("Location: ../users/friendspage.php?error=none");
        exit();
    }
} else {
    header("Location: ../users/friendspage.php?error=error");
    exit();
}
