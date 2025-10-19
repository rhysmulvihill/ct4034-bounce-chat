<?php
session_start();

if (isset($_POST['report'])) {
    $reporter = $_SESSION["userid"];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $reportedUid = $_POST['reportingUser'];
    $img = $_FILES['img'];



    require_once 'dbh.inc.php';
    require_once 'functions.inc.php';

    // Get usersId of user that was reported, by their username.
    $report = "SELECT usersId FROM users WHERE usersUid = '$reportedUid'";
    $result0 = mysqli_query($conn, $report);

    $row = mysqli_fetch_assoc($result0);
    $reportedId = $row['usersId'];

    

    // Check if the file was uploaded successfully
    if (isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['img'];

        // Define the directory to which the file should be uploaded
        $uploadDir = '../report_screenshots/';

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

        $sql = "INSERT INTO reports (reporterId, reportedId, subject, message, screenshot, status, statusBoolean) VALUES ($reporter, $reportedId, '$subject', '$message', '$filePath', 'Pending', '1');";
    } else {
        // There was an error uploading the file, so insert the post without an image
        $sql = "INSERT INTO reports (reporterId, reportedId, subject, message, status, statusBoolean) VALUES ($reporter, $reportedId, '$subject', '$message', 'Pending', '1');";
    }

    $result1 = mysqli_query($conn, $sql);

    
    header("Location: ../users/reportusers.php?error=none");
    exit();
   

} else {
    header("Location: ../users/reportusers.php");
    exit();
}

?>