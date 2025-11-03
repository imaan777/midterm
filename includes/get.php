<?php
require_once 'db.php';

$sql = "SELECT s.id, s.Name, s.Age, s.Roll_number, s.Email, s.Phone, c.Department FROM students s LEFT JOIN courses c ON s.id = c.Student_id";
$result = mysqli_query($conn, $sql);

$students = array();

if (mysqli_num_rows($result) > 0) {
  while($row = mysqli_fetch_assoc($result)) {
    $students[] = $row;
  }
} else {
  $students = array();
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Students Listing</title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="../style.css">
  <style>
 
    .students-table-card {
      background: #FFFFFF;
      border: 1px solid rgba(15, 23, 42, 0.06);
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 6px 18px rgba(8, 15, 36, 0.04);
      margin: 40px auto;
      max-width: 1400px;
      overflow-x: auto;
    }

    .students-table-header {
      margin-bottom: 24px;
    }

    .students-table-header h1 {
      font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      font-size: 28px;
      font-weight: 600;
      color: #0F172A;
      margin: 0 0 8px 0;
    }

    .students-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    .students-table thead {
      background: #F8FAFC;
    }

    .students-table th {
      padding: 14px 16px;
      text-align: left;
      font-weight: 600;
      font-size: 13px;
      color: #64748B;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      border-bottom: 1px solid rgba(15, 23, 42, 0.06);
      white-space: nowrap;
    }

    .students-table th:first-child {
      border-top-left-radius: 8px;
    }

    .students-table th:last-child {
      border-top-right-radius: 8px;
    }

    .students-table tbody tr {
      transition: background-color 0.2s ease;
      border-bottom: 1px solid rgba(15, 23, 42, 0.06);
    }

    .students-table tbody tr:hover {
      background-color: #F8FAFC;
    }

    .students-table tbody tr:last-child {
      border-bottom: none;
    }

    .students-table td {
      padding: 14px 16px;
      font-size: 14px;
      color: #0F172A;
      vertical-align: middle;
      min-height: 56px;
    }

    .name-cell {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .student-name {
      font-weight: 500;
      color: #0F172A;
      flex: 1;
      min-width: 150px;
    }

    .student-actions {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-shrink: 0;
    }

    .action-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 10px;
      font-size: 13px;
      font-weight: 500;
      border-radius: 8px;
      text-decoration: none;
      border: none;
      cursor: pointer;
      transition: all 0.2s ease;
      box-shadow: 0 1px 3px rgba(16, 24, 40, 0.06);
      font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    .action-btn:focus {
      outline: 2px solid #2563EB;
      outline-offset: 2px;
    }

    .action-btn-update {
      background: #2563EB;
      color: white;
    }

    .action-btn-update:hover {
      background: #1E40AF;
      box-shadow: 0 2px 6px rgba(37, 99, 235, 0.2);
    }

    .action-btn-delete {
      background: #EF4444;
      color: white;
    }

    .action-btn-delete:hover {
      background: #C53030;
      box-shadow: 0 2px 6px rgba(239, 68, 68, 0.2);
    }

    .action-btn i {
      font-size: 12px;
      pointer-events: none;
    }

    .action-btn form {
      display: inline;
      margin: 0;
      padding: 0;
    }

    .action-btn form button.action-btn {
      background: inherit;
      border: none;
      color: inherit;
      font: inherit;
      cursor: pointer;
      padding: 6px 10px;
      margin: 0;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .empty-state {
      text-align: center;
      padding: 48px 20px;
      color: #64748B;
      font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    .empty-state h2 {
      font-size: 18px;
      font-weight: 500;
      margin: 0;
      color: #64748B;
    }

    
    @media (max-width: 640px) {
      .students-table-card {
        padding: 16px;
        margin: 20px 10px;
      }

      .students-table {
        font-size: 13px;
      }

      .students-table th,
      .students-table td {
        padding: 10px 8px;
      }

      .name-cell {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
      }

      .student-actions {
        width: 100%;
        justify-content: flex-start;
      }

      .action-btn {
        flex: 1;
        justify-content: center;
      }
    }

    .visually-hidden {
      position: absolute;
      width: 1px;
      height: 1px;
      padding: 0;
      margin: -1px;
      overflow: hidden;
      clip: rect(0, 0, 0, 0);
      white-space: nowrap;
      border-width: 0;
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
        <li><a href="get.php" class="nav-btn-primary"><i class="fas fa-list"></i> List All Students</a></li>
        <li><a href="search.php" class="nav-btn-primary"><i class="fas fa-search"></i> Search Students</a></li>
      </ul>
    </div>
  </nav>

  <header><h1>All Students</h1></header>
  
  <div class="students-table-card">
    <?php if (empty($students)): ?>
      <div class="empty-state">
        <h2>No students found.</h2>
      </div>
    <?php else: ?>
      <table class="students-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Age</th>
            <th>Roll Number</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Department</th>
            <th>ID</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($students as $row): ?>
          <tr>
            <td class="name-cell">
              <span class="student-name"><?= $row["Name"] ?></span>
              <div class="student-actions">
                <a href="update.php?Student_id=<?= $row["id"] ?>" class="action-btn action-btn-update" aria-label="Update student <?= $row["Name"] ?>">
                  <i class="fas fa-edit" aria-hidden="true"></i>
                  <span>Update</span>
                </a>
                <form method="POST" action="delete.php" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete <?= $row['Name'] ?>?');">
                  <input type="hidden" name="Student_id" value="<?= $row["id"] ?>">
                  <button type="submit" class="action-btn action-btn-delete" aria-label="Delete student <?= $row["Name"] ?>">
                    <i class="fas fa-trash-alt" aria-hidden="true"></i>
                    <span>Delete</span>
                  </button>
                </form>
              </div>
            </td>
            <td><?= $row["Age"] ?></td>
            <td><?= $row["Roll_number"] ?></td>
            <td><?= $row["Email"] ?></td>
            <td><?= $row["Phone"] ?></td>
            <td><?= isset($row["Department"]) && $row["Department"] != "" ? $row["Department"] : 'N/A' ?></td>
            <td><?= $row["id"] ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
   <?php endif; ?>
  </div>
</body>
</html>