<?php 
include("connect.php");

// Only process delete if confirmed
if (isset($_GET['Deleteid']) && isset($_GET['confirm']) && $_GET['confirm'] == 'yes') {
    $id = mysqli_real_escape_string($conn, $_GET['Deleteid']);
    
    // Check if record exists before deleting
    $check_sql = "SELECT id FROM crud WHERE id = '$id'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        $sql = "DELETE FROM crud WHERE id = '$id'";
        $result = mysqli_query($conn, $sql);
        
        if ($result && mysqli_affected_rows($conn) > 0) {
            header("Location: display.php?msg=deleted");
            exit();
        } else {
            $error_message = "Error: Could not delete record. " . mysqli_error($conn);
        }
    } else {
        $error_message = "Error: Record not found.";
    }
} 
// Show confirmation if only ID is provided
else if (isset($_GET['Deleteid'])) {
    $id = mysqli_real_escape_string($conn, $_GET['Deleteid']);
    
    // Fetch record details for confirmation message
    $sql = "SELECT name, email FROM crud WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    
    if ($row = mysqli_fetch_assoc($result)) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Delete</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 600px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h4 class="mb-0">Confirm Delete</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <h5>Warning: This action cannot be undone!</h5>
                    <p class="mb-0">Are you sure you want to delete:</p>
                </div>
                
                <div class="mb-4 p-3 border rounded bg-light">
                    <p class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($row['name']); ?></p>
                    <p class="mb-0"><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="display.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Cancel & Return
                    </a>
                    <a href="delete.php?Deleteid=<?php echo $id; ?>&confirm=yes" 
                       class="btn btn-danger" 
                       onclick="this.innerHTML='Deleting...'; this.disabled=true;">
                        <i class="bi bi-trash"></i> Yes, Delete Permanently
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php
    } else {
        // Record not found
        echo '<div class="container mt-5">
                <div class="alert alert-warning">
                    <h4>Record Not Found</h4>
                    <p>The record you are trying to delete does not exist or has already been deleted.</p>
                    <a href="display.php" class="btn btn-primary">Return to List</a>
                </div>
              </div>';
    }
} else {
    // No ID specified
    echo '<div class="container mt-5">
            <div class="alert alert-danger">
                <h4>Invalid Request</h4>
                <p>No record ID specified for deletion.</p>
                <a href="display.php" class="btn btn-primary">Return to List</a>
            </div>
          </div>';
}

// Display error message if delete failed
if (isset($error_message)) {
    echo '<div class="container mt-5">
            <div class="alert alert-danger">
                <h4>Delete Failed</h4>
                <p>' . htmlspecialchars($error_message) . '</p>
                <a href="display.php" class="btn btn-primary">Return to List</a>
            </div>
          </div>';
}

mysqli_close($conn);
?>