<?php


/* An if statement which checks if the user accessed this page properly,
by signing up with valid details and clicking the submit (Sign Up) button. 
It is possible for a user to just type this file name (signup.inc.php) into their URL and bypass
any need to actually sign up */
if (isset($_POST["submit"])) {
    
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $username = $_POST["uid"];
    $email = $_POST["email"];
    $pwd = $_POST["pwd"];
    $pwdrepeat = $_POST["pwdrepeat"];

    require_once "dbh.inc.php";
    require_once "functions.inc.php";



    /* Error handling scripts for signup page which link to
    error handling functions in location: includes/functions.inc.php */

    #User has not entered data into a field (all fields are required)
    if (emptyInputSignup($fname, $lname, $username, $email, $pwd, $pwdrepeat) !== false) {
        header("location: ../users/signuppage.php?error=emptyinput");
        exit();
    }

    #User has not entered a valid username (uid)
    if (invalidUid($username) !== false) {
        header("location: ../users/signuppage.php?error=invalidusername");
        exit();
    }

    #User has not entered a valid email
    if (invalidEmail($email) !== false) {
        header("location: ../users/signuppage.php?error=invalidemail");
        exit();
    }

    #User's password does not match. This validation helps to ensure the correct password is entered.
    if (pwdMatch($pwd, $pwdrepeat) !== false) {
        header("location: ../users/signuppage.php?error=passwordsnotequal");
        exit();
    }

    #Checks to see if username is taken or not. $conn is used to connect to the DB and check this.
    if (uidExists($conn, $username, $email) !== false) {
        header("location: ../users/signuppage.php?error=usernametaken");
        exit();
    }

    #After successful input of their information, create user.
    createUser($conn, $fname, $lname, $username, $email, $pwd);


}
else {
    header("location: ../users/signuppage.php");
    exit();
}