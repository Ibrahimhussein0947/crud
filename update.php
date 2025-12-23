<?php 
include("connect.php");

$id=$_GET["updateid"];

if(isset($_POST["submit"])){
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $mobile = mysqli_real_escape_string($conn, $_POST["mobile"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);
    
    // Hash password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Fixed SQL query - removed quotes around table name, corrected syntax
    $sql = "INSERT INTO crud (name, email, mobile, password) 
            VALUES ('$name', '$email', '$mobile', '$hashed_password')";
    
    $result = mysqli_query($conn, $sql);
    
    if($result){
        // echo "<div class='alert alert-success'>Data inserted successfully</div>";
        header("location: display.php");
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD Operations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        .container {
            max-width: 600px;
            margin-top: 50px;
        }
    </style>
  </head>
  <body>
    <div class="container">
        <h1 class="text-center mb-4">CRUD Operation - Create User</h1>
        <form method="post" action="">
            <div class="mb-3">
                <label class="form-label">Enter Name</label>
                <input type="text" class="form-control" name="name" placeholder="Enter Your Name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Enter Email</label>
                <input type="email" class="form-control" name="email" placeholder="Enter Your Email" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Enter Mobile</label>
                <input type="tel" class="form-control" name="mobile" placeholder="+251********" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" placeholder="Enter Your Password" required>
            </div>
            <button type="submit" class="btn btn-primary" name="submit">Update</button>
            <a href="display.php" class="btn btn-secondary">View Users</a>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+IAW5CgCk6p8K6F8C46p48K6F8F2Q" crossorigin="anonymous"></script>
  </body>
</html>