<?php
// start session to check logged in user
session_start();

// if user is not logged in, redirect to login page
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// include database connection file
include "dbconnection.php";

// check if search button is used
if (isset($_GET['search'])) {

    // get search text from input field
    $search = $_GET['search'];

    // SQL query to search student by name or registration number
    $sql = "SELECT * FROM students 
            WHERE student_name LIKE ? OR reg_no LIKE ?";

    // prepare SQL query for security
    $stmt = mysqli_prepare($conn, $sql);

    // add % sign to search text
    $like = "%$search%";

    // bind search values to query
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);

    // execute search query
    mysqli_stmt_execute($stmt);

    // get search results
    $result = mysqli_stmt_get_result($stmt);

} else {

    // if no search, select all students
    $result = mysqli_query($conn, "SELECT * FROM students");
}

// variable to store student data when editing
$editData = null;

// check if edit button is clicked
if (isset($_GET['edit'])) {

    // get student id from URL
    $id = $_GET['edit'];

    // get selected student details
    $editResult = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");

    // fetch student data into array
    $editData = mysqli_fetch_assoc($editResult);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <!--  CSS link -->
<link rel="stylesheet" href="style.css">

    <!-- bootstrap CSS link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="dashboard-bg">


<div class="container mt-4">

<div class="top-bar d-flex justify-content-between align-items-center">
    <h5>👋 Hello, <?= $_SESSION['user'] ?>! Ready to manage students today?</h5>
    <a href="logout.php" class="btn btn-danger">Logout</a>
</div>

    <!-- page heading -->
    <h2 class="text-center mb-4">College Management System</h2>

    

    <!-- student add / edit form -->
    <div class="card mb-4 shadow">
        <div class="card-body">

            <!-- change title based on add or edit -->
            <h4><?= $editData ? "Edit Student" : "Add Student" ?></h4>

            <!-- form sends data to api.php -->
            <form method="POST" action="api.php" class="row g-3">

                <!-- hidden field to store student id when editing -->
                <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

                <!-- student name input -->
                <div class="col-md-6">
                    <input type="text" name="student_name" class="form-control"
                           placeholder="Student Name"
                           value="<?= $editData['student_name'] ?? '' ?>" required>
                </div>

                <!-- registration number input -->
                <div class="col-md-6">
                    <input type="text" name="reg_no" class="form-control"
                           placeholder="Registration Number"
                           value="<?= $editData['reg_no'] ?? '' ?>" required>
                </div>

                <!-- course dropdown -->
                <div class="col-md-6">
                    <select name="course" class="form-control" required>
                        <option value="">-- Select Course --</option>
                        <?php
                        // available courses list
                        $courses = ["HNDIT","HNDA","HNDM","HNDE"];

                        // loop courses and show selected value when editing
                        foreach ($courses as $c) {
                            $selected = ($editData && $editData['course'] == $c) ? "selected" : "";
                            echo "<option value='$c' $selected>$c</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- email input -->
                <div class="col-md-6">
                    <input type="email" name="email" class="form-control"
                           placeholder="Email Address"
                           value="<?= $editData['email'] ?? '' ?>" required>
                </div>

                <!-- form buttons -->
                <div class="col-12">

                    <?php if ($editData) { ?>
                        <!-- update button when editing -->
                        <button class="btn btn-primary" name="update_student">Update Student</button>

                        <!-- cancel edit and go back -->
                        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                    <?php } else { ?>
                        <!-- add button for new student -->
                        <button class="btn btn-success" name="add_student">Add Student</button>
                    <?php } ?>

                </div>

            </form>
        </div>
    </div>

    <!-- search and load buttons -->
    <form method="GET" class="mb-3">
        <div class="input-group">

            <!-- search input -->
            <input type="text" name="search" class="form-control"
                   placeholder="Search by Name or Reg No">

            <!-- find button -->
            <button class="btn btn-primary">Find</button>

            <!-- load all students button -->
            <a href="dashboard.php?show=1" class="btn btn-info">Load Students</a>
        </div>
    </form>

    <!-- student table -->
    <?php if (isset($_GET['show']) || isset($_GET['search'])) { ?>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-striped">

                <!-- table headings -->
                <tr>
                    <th>Name</th>
                    <th>Reg No</th>
                    <th>Course</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>

                <!-- loop students and show data -->
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['student_name'] ?></td>
                    <td><?= $row['reg_no'] ?></td>
                    <td><?= $row['course'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td>
                        <!-- edit button -->
                        <a href="dashboard.php?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>

                        <!-- delete button -->
                        <a href="api.php?delete=<?= $row['id'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>

            </table>

        </div>
    </div>

    <?php } ?>

</div>

</body>
</html>
