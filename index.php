<?php
include 'includes/db.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Student Management System</title>
 
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <nav class="navbar">
    <div class="navbar-container">
      <a href="index.php" class="navbar-brand">
        <i class="fas fa-graduation-cap"></i>
        <span>Student Management</span>
      </a>
      <ul class="navbar-nav">
        <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="includes/get.php" class="nav-btn-primary"><i class="fas fa-list"></i> List All Students</a></li>
      </ul>
    </div>
  </nav>

  <header>
    <h1>Student Management System</h1>
    <p style="margin: 12px 0 0 0; opacity: 0.9; font-size: 16px;">Register a new student</p>
  </header>
  
  <form class="form-box" action="includes/insert.php" method="post">
    <p>STUDENT INFORMATION</p>
    <label for="Name">Full Name:</label>
    <input type="text" placeholder="Enter student's full name" name="Name" id="Name" required>

    <label for="Age">Age:</label>
    <input type="number" placeholder="Enter age" name="Age" id="Age" min='15' max='70' required>

    <label for="Roll_number">Roll Number:</label>
    <input type="text" placeholder="Enter roll number" name="Roll_number" id="Roll_number" required>

    <label for="Email">Email:</label>
    <input type="email" placeholder="Enter email address" name="Email" id="Email" required>

    <label for="Phone">Phone:</label>
    <input type="text" placeholder="Enter phone number" name="Phone" id="Phone" required>
    
    <p style="margin-top: 32px; margin-bottom: 8px;">DEPARTMENT INFORMATION</p>

    <label for="Department" style="margin-top: 20px;">Choose Department:</label>
    <select id="Department" name="Department" required>
      <option value="" disabled selected>Select A Department</option>
      <option value="Computer Science">Computer Science</option>
      <option value="Accounts and Finance">Accounts and Finance</option>
      <option value="Business and Administration">Business and Administration</option>
      <option value="Social Sciences">Social Sciences</option>
    </select>

    <label for="Reg_date">Registration Date:</label>
    <input type="date" name="Reg_date" id="Reg_date" required>

    <button type="submit">
      <i class="fas fa-paper-plane"></i> Submit Registration
    </button>
  </form>
</body>
</html>
