<?php
// start session to store login details
session_start();

// include database connection file
include "dbconnection.php";

// get username and password from login form
$username = $_POST['username'];
$password = $_POST['password'];

// SQL query to check username in users table
$sql = "SELECT * FROM users WHERE username = ?";

// prepare SQL query for security
$stmt = mysqli_prepare($conn, $sql);

// bind username value to SQL query
mysqli_stmt_bind_param($stmt, "s", $username);

// execute query
mysqli_stmt_execute($stmt);

// get result from executed query
$result = mysqli_stmt_get_result($stmt);

// check if exactly one user exists with that username
if (mysqli_num_rows($result) == 1) {

    // fetch user data from database
    $row = mysqli_fetch_assoc($result);

    // verify entered password with hashed password in database
    if (password_verify($password, $row['password'])) {

        // store username in session after successful login
        $_SESSION['user'] = $row['username'];

        // redirect user to dashboard
        header("Location: dashboard.php");
        exit();
    }
}

// if username or password is incorrect, redirect back to login page
header("Location: index.php?error=invalid");
exit();
?>
