<?php
// connect database file
include "dbconnection.php";



// ADD STUDENT FUNCTION

if (isset($_POST['add_student'])) {

    // SQL query to insert student details into students table
    $sql = "INSERT INTO students (student_name, reg_no, course, email)
            VALUES (?, ?, ?, ?)";

    // prepare the SQL query for security
    $stmt = mysqli_prepare($conn, $sql);

    // bind form values to SQL query
    mysqli_stmt_bind_param(
        $stmt,
        "ssss",                       // all values are strings
        $_POST['student_name'],       // student name from form
        $_POST['reg_no'],             // registration number
        $_POST['course'],             // selected course
        $_POST['email']               // email address
    );

    // execute insert query
    mysqli_stmt_execute($stmt);

    // after adding student, go back to dashboard and show table
    header("Location: dashboard.php?show=1");
    exit(); // stop further code execution
}



// UPDATE STUDENT FUNCTION

if (isset($_POST['update_student'])) {

    // SQL query to update existing student details
    $sql = "UPDATE students SET
            student_name = ?,
            reg_no = ?,
            course = ?,
            email = ?
            WHERE id = ?";

    // prepare SQL query
    $stmt = mysqli_prepare($conn, $sql);

    // bind updated values and student id
    mysqli_stmt_bind_param(
        $stmt,
        "ssssi",                      // 4 strings + 1 integer (id)
        $_POST['student_name'],       // updated name
        $_POST['reg_no'],             // updated reg no
        $_POST['course'],             // updated course
        $_POST['email'],              // updated email
        $_POST['id']                  // student id
    );

    // execute update query
    mysqli_stmt_execute($stmt);

    // after update, redirect to dashboard and show table
    header("Location: dashboard.php?show=1");
    exit();
}



// DELETE STUDENT FUNCTION

if (isset($_GET['delete'])) {

    // SQL query to delete student using id
    $sql = "DELETE FROM students WHERE id = ?";

    // prepare delete query
    $stmt = mysqli_prepare($conn, $sql);

    // bind student id to query
    mysqli_stmt_bind_param(
        $stmt,
        "i",               // id is integer
        $_GET['delete']    // student id from URL
    );

    // execute delete query
    mysqli_stmt_execute($stmt);

    // after deleting, redirect to dashboard and show updated table
    header("Location: dashboard.php?show=1");
    exit();
}
