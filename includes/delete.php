<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Student_id = $_POST["Student_id"];
    $Student_id = trim($Student_id);
    
    if (empty($Student_id)) {
        echo "Student ID is required.";
        exit;
    }

    $sql = "DELETE FROM courses WHERE Student_id=$Student_id";

    if (mysqli_query($conn, $sql)) {
        $sql2 = "DELETE FROM students WHERE id=$Student_id";

        if (mysqli_query($conn, $sql2)) {
            echo "Record deleted successfully";
            header("Location: ../index.php");
            exit;
        } else {
            echo "Error deleting record: " . mysqli_error($conn);
        }
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Student</title>
 
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="../style.css">
  <style>
    .delete-form-box {
      background: #ffffff;
      max-width: 500px;
      margin: 40px auto;
      padding: 40px;
      border: 1px solid rgba(15, 23, 42, 0.08);
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
    }

    .delete-form-box button {
      background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .delete-form-box button:hover {
      background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(239, 68, 68, 0.4);
    }
  </style>
</head>
<body>
 
  <nav class="navbar">
    <div class="navbar-container">
      <a href="../index.php" class="navbar-brand">
        <i class="fas fa-graduation-cap"></i>
        <span>Student Management</span>
      </a>
      <ul class="navbar-nav">
        <li><a href="../index.php"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="get.php"><i class="fas fa-list"></i> List All Students</a></li>
        <li><a href="search.php"><i class="fas fa-search"></i> Search Students</a></li>
      </ul>
    </div>
  </nav>

  <header>
    <h1>Delete Student Record</h1>
    <p style="margin: 12px 0 0 0; opacity: 0.9; font-size: 16px;">Remove a student from the system</p>
  </header>

  <form class="form-box delete-form-box" action="delete.php" method="POST">
    <p>DELETE STUDENT</p>
    <label for="Student_id">Enter Student ID to Delete:</label>
    <input type="number" id="Student_id" name="Student_id" placeholder="Enter student ID" required>
    <button type="submit" onclick="return confirm('Are you sure you want to delete this student? This action cannot be undone.');">
      <i class="fas fa-trash-alt"></i> Delete Student
    </button>
  </form>
</body>
</html>
