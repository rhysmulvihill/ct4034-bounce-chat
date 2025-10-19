<?php

# Isset function checks if user accessed this page by submit button.
if (isset($_POST["submit"])) {
    
    #Checks both email and username (but we will call this variable username still)
    $username = $_POST["uid"];
    $pwd = $_POST["pwd"];

    # References to the two different documents. DBH and functions.
    require_once 'dbh.inc.php';
    require_once 'functions.inc.php';

    if (emptyInputLogin($username, $pwd) !== false) {
        header("location: ../users/loginpage.php?error=emptyinput");
        exit();
    }

    loginUser($conn, $username, $pwd);
}
else {
    header("location: ../users/loginpage.php");
    exit();
}

?>