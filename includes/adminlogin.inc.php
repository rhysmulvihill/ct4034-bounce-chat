<?php

# Isset function checks if user accessed this page by submit button.
if (isset($_POST["submit"])) {
    
    # Declares variables. Admin password and email.
    $adminUid = $_POST["uid"];
    $adminPwd = $_POST["pwd"];

    # References to the two different documents. DBH and functions.
    require_once 'dbh.inc.php';
    require_once 'functions.inc.php';

    # Calls the function for admin login.

    loginAdmin($conn, $adminUid, $adminPwd);

}
else {
    header("location: ../admin/adminlogin.php");
    exit();
}