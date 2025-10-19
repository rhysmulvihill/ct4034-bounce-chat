<?php
include('dbh.inc.php');
#INPUT VALIDATION FUNCTIONS

# Empty function checks if input fields are empty.
function emptyInputSignup($fname, $lname, $username, $email, $pwd, $pwdrepeat) {
    $result;
    if (empty($fname) || empty($lname) || empty($username) || empty($email) || empty($pwd) || empty($pwdrepeat)) {
        $result = true;
    }
    else {
        $result = false;
    }
    return $result;
}

#Preg match function checks for specific characters in a field.
function invalidUid($username) {
    $result;
    if (!preg_match("/^[a-zA-Z0-9]+$/", $username)) {
        $result = true;
    }
    else {
        $result = false;
    }
    return $result;
}

# Filter_var function validates an email.
function invalidEmail($email) {
    $result;
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $result = true;
    }
    else {
        $result = false;
    }
    return $result;
}

# Checks to see if the repeated password matches the original password.
function pwdMatch($pwd, $pwdrepeat) {
    $result;
    if ($pwd !== $pwdrepeat) {
        $result = true;
    }
    else {
        $result = false;
    }
    return $result;
}

# Checks to see if username is free or taken.
function uidExists($conn, $username, $email) {
    $sql = "SELECT * FROM users WHERE usersUid = ? OR usersEmail = ?;";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header("location: ../users/signuppage.php?error=stmtfailed");
        exit();
    }
    mysqli_stmt_bind_param($stmt, "ss", $username, $email);
    mysqli_stmt_execute($stmt);

    $resultData = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($resultData)) {
        return $row;
    }
    else {
        $result = false;
        return $result;
    }
    mysqli_stmt_close($stmt);
}

# Signs up the user to the website. Inputs their data into the database.
function createUser($conn, $fname, $lname, $username, $email, $pwd) {
    $sql = "INSERT INTO users (usersFirstName, usersLastName, usersUid, usersEmail, usersPwd) VALUES (?, ?, ?, ?, ?);";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header("location: ../users/signuppage.php?error=stmtfailed");
        exit();
    }

    #Hashes the password so it is not stored in plain-text.
    $hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);

    mysqli_stmt_bind_param($stmt, "sssss", $fname, $lname, $username, $email, $hashedPwd);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("location: ../users/signuppage.php?error=none");
}

# Empty function checks if input fields are empty in login.
function emptyInputLogin($username, $pwd) {
    $result;
    if (empty($username) || empty($pwd)) {
        $result = true;
    }
    else {
        $result = false;
    }
    return $result;
}


# Function allows a user to use either email OR username to login.
# Our uidExists function on line 53 has a SQL statement (line 54) where one
# output has to be true, either email or username.
function loginUser($conn, $username, $pwd) {
    $uidExists = uidExists($conn, $username, $username);

    if ($uidExists === false) {
        header("location: ../users/loginpage.php?error=wronglogin");
        exit();
    }


    # Comparing inputted password to hashed password in database.
    $pwdHashed = $uidExists["usersPwd"];
    $checkPwd = password_verify($pwd, $pwdHashed);

    if ($checkPwd === false) {
        header("location: ../users/loginpage.php?error=wronglogin");
        exit();
    }

    if ($checkPwd === true && $uidExists['suspended'] == '1' && $uidExists['documentRequest'] == '1') {
        session_start();
        $_SESSION["usersid_suspended_docs"] = $uidExists["usersId"];
        header("location: ../users/identity.php?error=suspended_docs");
        exit();
    }

    if ($checkPwd === true && $uidExists['suspended'] == '0' && $uidExists['documentRequest'] == '1') {
        session_start();
        $_SESSION["usersid_suspended_docs"] = $uidExists["usersId"];
        header("location: ../users/identity.php?error=docs");
        exit();
    }

    if ($checkPwd === true && $uidExists['suspended'] == '1' && $uidExists['documentRequest'] == '0') {
        header("location: ../users/loginpage.php?error=suspended");
        exit();
    }

    # Starts a login session which links to the userId in the database.
    else if ($checkPwd === true) {
        session_start();
        $_SESSION["userid"] = $uidExists["usersId"];
        $_SESSION["useruid"] = $uidExists["usersUid"];
        $_SESSION["fname"] = $uidExists["usersFirstName"];
        $_SESSION["lname"] = $uidExists["usersLastName"];
        $_SESSION["email"] = $uidExists["usersEmail"];
        header("location: ../users/index.php");
        exit();
    }
}


# This function checks if the username the admin typed in is in the database. We will use this later
# to help with admin login.

function AdminUidExists($conn, $adminUid) {
    $sql = "SELECT * FROM adminlogin WHERE adminEmail = ?;";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header("location: ../users/signuppage.php?error=stmtfailed");
        exit();
    }
    mysqli_stmt_bind_param($stmt, "s", $adminUid);
    mysqli_stmt_execute($stmt);

    $resultData = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($resultData)) {
        return $row;
    }
    else {
        $result = false;
        return $result;
    }
    mysqli_stmt_close($stmt);
}


# Function for admin login. 

function loginAdmin($conn, $adminUid, $adminPwd) {
    $adminUidExists = AdminUidExists($conn, $adminUid);

    if ($adminUidExists === false) {
        header("location: ../admin/adminlogin.php?error=wronglogin");
        exit();
    }


    # Comparing inputted password to hashed password in database.
    $pwdHashed = $adminUidExists["adminPwd"];
    $checkPwd = password_verify($adminPwd, $pwdHashed);

    if ($checkPwd === false) {
        header("location: ../admin/adminlogin.php?error=wronglogin");
        exit();
    }

    # Starts a login session which contains the admins email, name, and adminId.
    else if ($checkPwd === true) {
        session_start();
        $_SESSION["adminFirstName"] = $adminUidExists["adminFirstName"];
        $_SESSION["adminEmail"] = $adminUidExists["adminEmail"];
        $_SESSION["adminId"] = $adminUidExists["adminId"];

        header("location: ../admin/adminControlPanel.php");
        exit();
    }
}


# This function is an empty input validation function for the posts form on index.php.
function emptyPost($post, $file, $lat, $long) {
    if (empty($post) && ($file['error'] === UPLOAD_ERR_NO_FILE) && empty($lat) && empty($long)) {
        return true;
    } else {
        return false;
    }
}


# Function allows the creation of admin users only when admin signup files are in their correct directory.
# For security, these files have been removed so normal users cant make admin accounts.
function createAdminUser($conn, $admin_name, $admin_email, $admin_pwd) {
    $sql = "INSERT INTO adminlogin (adminFirstName, adminEmail, adminPwd) VALUES (?, ?, ?);";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header("location: ../admin/adminSignup.php?error=stmtfailed");
        exit();
    }

    #Hashes the password so it is not stored in plain-text.
    $hashedPwd = password_hash($admin_pwd, PASSWORD_DEFAULT);

    mysqli_stmt_bind_param($stmt, "sss", $admin_name, $admin_email, $hashedPwd);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("location: ../admin/adminSignup.php?error=none");
}








