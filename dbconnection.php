<?php
// create connection to MySQL database
// localhost = server
// root = username
// empty string = password
// college_management = database name
$conn = mysqli_connect("localhost", "root", "", "college_management");

// check if database connection is not successful
if (!$conn) {

    // stop program and show error message
    die("Database connection failed");
}
?>

