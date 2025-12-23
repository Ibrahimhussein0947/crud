<?php 
include("connect.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CRUD OPERATION</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <style>
    a {
      text-decoration: none;
    }
    .btn a {
      color: white;
    }
  </style>
</head>
<body>
  <div class="container my-5">
    <h1 class="text-center mb-4">User Management</h1>
    <button class="btn btn-primary my-3">
      <a href="user.php" class="text-light">Add User</a>
    </button>
    
    <?php
    // Display success message if redirected from delete/update
    if (isset($_GET['msg'])) {
      $msg = $_GET['msg'];
      if ($msg == 'deleted') {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Record deleted successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
      } elseif ($msg == 'updated') {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Record updated successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
      }
    }
    ?>
    
    <table class="table table-striped table-bordered table-hover">
      <thead class="table-dark">
        <tr>
          <th scope="col">ID</th>
          <th scope="col">Name</th>
          <th scope="col">Email</th>
          <th scope="col">Mobile</th>
          <th scope="col">Password</th>
          <th scope="col">Operations</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $sql = "SELECT * FROM crud";
        $result = mysqli_query($conn, $sql);
        
        if ($result && mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            $id = $row["id"];
            $name = $row["name"];
            $email = $row["email"];
            $mobile = $row["mobile"];
            $password = $row["password"];
        ?>
        <tr>
          <td><?php echo htmlspecialchars($id); ?></td>
          <td><?php echo htmlspecialchars($name); ?></td>
          <td><?php echo htmlspecialchars($email); ?></td>
          <td><?php echo htmlspecialchars($mobile); ?></td>
          <td><?php echo substr(htmlspecialchars($password), 0, 15) . '...'; ?></td>
          <td>
            <button class="btn btn-primary btn-sm">
              <a href="update.php?updateid=<?php echo $id; ?>" class="text-light">Update</a>
            </button>
            <button class="btn btn-danger btn-sm" 
              onclick="return confirm('Are you sure you want to delete this record?')">
              <a href="delete.php?Deleteid=<?php echo $id; ?>" class="text-light">Delete</a>
            </button>
          </td>
        </tr>
        <?php 
          }
        } else {
          echo '<tr><td colspan="6" class="text-center">No records found</td></tr>';
        }
        ?>
      </tbody>
    </table>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+IAW5CgCk6p8K6F8C46p48K6F8F2Q" crossorigin="anonymous"></script>
</body>
</html>