<?php
session_start();
// Connect to the database
require_once('dbh.inc.php');

// Get the post ID from the query string
$postId = $_GET['postId'];

// Get the user ID from the session variable
$userId = $_SESSION['userid'];

// Check if the user has already liked the post
$query = "SELECT * FROM likes WHERE postId = $postId AND usersId = $userId";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) == 0) {
    // User has not liked the post, so update the likes column in the posts table
    $query = "UPDATE posts SET likes = likes + 1 WHERE postId = $postId";
    mysqli_query($conn, $query);

    // Insert a row into the likes table to record that the user has liked the post
    $query = "INSERT INTO likes (postId, usersId) VALUES ($postId, $userId)";
    mysqli_query($conn, $query);
}

// Redirect the user back to the page they were on
header("location: ../users/index.php");
