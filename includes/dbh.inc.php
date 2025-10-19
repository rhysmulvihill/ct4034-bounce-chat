<?php
# This is a database handler file (dbh) and will be used to connect to our database

#Login details
$serverName = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "bcdatabase1";

#Connection to the database
$conn = mysqli_connect($serverName, $dbUsername, $dbPassword, $dbName);

#Error message in case connection to the DB fails.
if (!$conn) {
    die("Connection failed!" . mysqli_connect_error());
}
?>

