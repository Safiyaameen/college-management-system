<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <!-- css link -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

    <!-- bootstrap CSS for styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<!-- light background color -->
<body class="login-bg">


<!-- center login card vertically and horizontally -->
<div class="container d-flex justify-content-center align-items-center" style="height:100vh">

  <!-- login card -->
  <div class="card p-4 shadow login-card" style="width:400px">


    <!-- logo and system title -->
    <div class="text-center mb-3">

        <!-- college logo image -->
        <img src="logo.png" width="80">

        <!-- system name -->
        <h4 class="mt-2">College Management System</h4>
    </div>

    <!-- login heading -->
    <h3 class="text-center">Login</h3>

    <?php
    // check if login error is sent from login.php
    if (isset($_GET['error'])) {

        // show error message when username or password is wrong
        echo "<div class='alert alert-danger'>Invalid username or password</div>";
    }
    ?>

    <!-- login form -->
    <form method="POST" action="login.php">

        <!-- username input -->
        <input type="text" name="username"
               class="form-control mb-3"
               placeholder="Username"
               autocomplete="off"
               required>

        <!-- password input -->
        <input type="password" name="password"
               class="form-control mb-3"
               placeholder="Password"
               autocomplete="new-password"
               required>

        <!-- login button -->
        <button type="submit" class="btn btn-primary w-100">
            Login
        </button>

    </form>
  </div>
</div>

</body>
</html>
