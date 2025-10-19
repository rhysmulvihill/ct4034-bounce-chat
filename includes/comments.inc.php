<?php
session_start();

if (isset($_POST['comment-submit'])) {
    $comment = $_POST['comment'];
    $usersId = $_SESSION["userid"];
    $postId = $_GET['postId'];

    require_once 'dbh.inc.php';
    require_once 'functions.inc.php';

    $stmt = mysqli_stmt_init($conn);
    $sql = "INSERT INTO comments (postId, usersId, comment) VALUES (?, ?, ?)";
    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header("Location: ../users/index.php?error=sqlerror");
        exit();
    } else {
        mysqli_stmt_bind_param($stmt, "sss", $postId, $usersId, $comment);
        mysqli_stmt_execute($stmt);
        header("Location: ../users/index.php");
        exit();
    }
} else {
    header("Location: ../users/index.php");
    exit();
}
?>
