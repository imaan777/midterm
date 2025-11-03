<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Student_id = $_POST["Student_id"];
    $Update_Name = $_POST["Update_Name"];
    $Update_Age = $_POST["Update_Age"];
    $Update_Department = $_POST["Update_Department"];
    $Update_Reg_date = $_POST["Update_Reg_date"];
    
    $Student_id = trim($Student_id);
    $Update_Name = trim($Update_Name);
    $Update_Age = trim($Update_Age);
    $Update_Department = trim($Update_Department);
    $Update_Reg_date = trim($Update_Reg_date);

    if (empty($Student_id)) {
        echo "Student ID is required.";
        exit;
    }

    if (!empty($Update_Name) || !empty($Update_Age)) {
        $updateFields = array();
        
        if (!empty($Update_Name)) {
            $updateFields[] = "Name='$Update_Name'";
        }
        
        if (!empty($Update_Age)) {
            $updateFields[] = "Age='$Update_Age'";
        }
        
        if (count($updateFields) > 0) {
            $sql = "UPDATE students SET " . implode(", ", $updateFields) . " WHERE id=$Student_id";

            if (mysqli_query($conn, $sql)) {
                if (!empty($Update_Department) || !empty($Update_Reg_date)) {
                    $updateFields2 = array();
                    
                    if (!empty($Update_Department)) {
                        $updateFields2[] = "Department='$Update_Department'";
                    }
                    
                    if (!empty($Update_Reg_date)) {
                        $updateFields2[] = "Reg_date='$Update_Reg_date'";
                    }
                    
                    if (count($updateFields2) > 0) {
                        $sql2 = "UPDATE courses SET " . implode(", ", $updateFields2) . " WHERE Student_id=$Student_id";

                        if (mysqli_query($conn, $sql2)) {
                            echo "Record updated successfully";
                            header("Location: ../index.php");
                            exit;
                        } else {
                            echo "Error updating record: " . mysqli_error($conn);
                        }
                    } else {
                        echo "Record updated successfully";
                        header("Location: ../index.php");
                        exit;
                    }
                } else {
                    echo "Record updated successfully";
                    header("Location: ../index.php");
                    exit;
                }
            } else {
                echo "Error updating record: " . mysqli_error($conn);
            }
        }
    } else if (!empty($Update_Department) || !empty($Update_Reg_date)) {
        $updateFields2 = array();
        
        if (!empty($Update_Department)) {
            $updateFields2[] = "Department='$Update_Department'";
        }
        
        if (!empty($Update_Reg_date)) {
            $updateFields2[] = "Reg_date='$Update_Reg_date'";
        }
        
        if (count($updateFields2) > 0) {
            $sql2 = "UPDATE courses SET " . implode(", ", $updateFields2) . " WHERE Student_id=$Student_id";

            if (mysqli_query($conn, $sql2)) {
                echo "Record updated successfully";
                header("Location: ../index.php");
                exit;
            } else {
                echo "Error updating record: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update Student</title>
 
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="../style.css">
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
    <h1>Update Student Information</h1>
    <p style="margin: 12px 0 0 0; opacity: 0.9; font-size: 16px;">Modify student details below</p>
  </header>

  <form class="form-box" action="update.php" method="POST">
    <p>STUDENT INFORMATION</p>
    
    <label for="Student_id">Student ID:</label>
    <input type="number" id="Student_id" name="Student_id" value="<?= isset($_GET['Student_id']) ? $_GET['Student_id'] : '' ?>" readonly required>

    <label for="Update_Name">Name:</label>
    <input type="text" id="Update_Name" name="Update_Name" placeholder="Enter new name">

    <label for="Update_Age">Age:</label>
    <input type="number" id="Update_Age" name="Update_Age" placeholder="Enter new age">

    <p>DEPARTMENT INFORMATION</p>

    <label for="Update_Department">Department:</label>
    <select id="Update_Department" name="Update_Department">
      <option value="" disabled selected>Select Department</option>
      <option value="Computer Science">Computer Science</option>
      <option value="Accounts and Finance">Accounts and Finance</option>
      <option value="Business and Administration">Business and Administration</option>
      <option value="Social Sciences">Social Sciences</option>
    </select>

    <label for="Update_Reg_date">Registration Date:</label>
    <input type="date" id="Update_Reg_date" name="Update_Reg_date">

    <button type="submit">
      <i class="fas fa-save"></i> Save Changes
    </button>
  </form>
</body>
</html>
