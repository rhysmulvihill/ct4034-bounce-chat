<?php
session_start();

if (isset($_POST['submit'])) {


    $usersId = $_SESSION['usersid_suspended_docs'];
    $document = $_FILES['document'];
    $fname = $_POST['fname'];
    $mname = $_POST['mname'];
    $lname = $_POST['lname'];
    $sex = $_POST['sex'];
    $dob = $_POST['dob'];
    $issued = $_POST['passportIssued'];
    $expiry = $_POST['passportExpiry'];
    $passportNum = $_POST['passNumber'];
    $nationality = $_POST['nationality'];
    $city = $_POST['birth'];
    $country = $_POST['country'];



    require_once 'dbh.inc.php';
    require_once 'functions.inc.php';

    // Check if the file was uploaded successfully
    if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['document'];

        // Define the directory to which the file should be uploaded
        $uploadDir = '../passport_images/';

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

        $stmt = $conn->prepare("INSERT INTO passport (usersId, passport, firstName, middleName, lastName, sex, dateOfBirth, passportIssued, passportExpiry, passportNumber, nationality, cityOfBirth, country) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("issssssssssss", $usersId, $filePath, $fname, $mname, $lname, $sex, $dob, $issued, $expiry, $passportNum, $nationality, $city, $country);

        $stmt->execute();

    } else {

        header("Location: ../users/indentity.php?error=uploadFailed");
    }



    header("Location: ../users/loginpage.php?error=documentUploaded");
    exit();
   
} else {
    header("Location: ../users/identity.php");
    exit();
}

?>
