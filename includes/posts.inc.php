<?php
session_start();

if (isset($_POST["submit"])) {
    $post = $_POST["posttext"];
    $userId = $_SESSION["userid"];
    $file = $_FILES['imgInp'];
    $lat = $_POST["latitude"];
    $long = $_POST["longitude"];

    require_once 'dbh.inc.php';
    require_once 'functions.inc.php';

    // Check if the post text and location are not empty
    if (emptyPost($post, $file, $lat, $long) !== false) {
        header("location: ../users/index.php?error=emptyinput");
        exit();
    }

    // Check if the file was uploaded successfully
    if (isset($_FILES['imgInp']) && $_FILES['imgInp']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['imgInp'];

        // Define the directory to which the file should be uploaded
        $uploadDir = '../post_images/';

        // Create the directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir);
        }

        // Generate a unique filename
        $filename = uniqid() . '-' . $file['name'];

        // Move the uploaded file to the destination directory
        move_uploaded_file($file['tmp_name'], $uploadDir . $filename);

        // Save the file path to the database
        $filePath = $uploadDir . $filename;

        $sql = "INSERT INTO posts (usersId, post, image, latitude, longitude) VALUES ($userId, '$post', '$filePath', '$lat', '$long');";
    } else {
        // There was an error uploading the file, so insert the post without an image
        $sql = "INSERT INTO posts (usersId, post, latitude, longitude) VALUES ($userId, '$post', '$lat', '$long');";
    }

    mysqli_query($conn, $sql);

    header("Location: ../users/index.php?error=none");
    exit();
} else {
    header("Location: ../users/index.php");
    exit();
}
