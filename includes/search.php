<?php
require_once 'db.php';

$search_results = array();
$search_query = "";

if ($_SERVER["REQUEST_METHOD"] == "GET" && !empty($_GET["query"])) {
    $search_query = trim($_GET["query"]);
    
    if (!empty($search_query)) {
        $sql = "SELECT s.id, s.Name, s.Age, s.Roll_number, s.Email, s.Phone, c.Department FROM students s LEFT JOIN courses c ON s.id = c.Student_id WHERE s.Name LIKE '%$search_query%' OR s.Roll_number LIKE '%$search_query%' OR s.Email LIKE '%$search_query%'";
        
        $result = mysqli_query($conn, $sql);
        
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $search_results[] = $row;
            }
        }
    }
}

$searchTerm = $search_query;
$students = $search_results;

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Search Students</title>
 
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="../style.css">
  <style>
    .search-results-card {
      background: #ffffff;
      border: 1px solid rgba(15, 23, 42, 0.08);
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
      margin: 40px auto;
      max-width: 1400px;
      padding: 40px;
      overflow-x: auto;
    }

    .search-results-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    .search-results-table thead {
      background: #f8fafc;
    }

    .search-results-table th {
      padding: 14px 16px;
      text-align: left;
      font-weight: 600;
      font-size: 13px;
      color: #64748b;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      border-bottom: 1px solid rgba(15, 23, 42, 0.06);
    }

    .search-results-table tbody tr {
      transition: background-color 0.2s ease;
      border-bottom: 1px solid rgba(15, 23, 42, 0.06);
    }

    .search-results-table tbody tr:hover {
      background-color: #f8fafc;
    }

    .search-results-table tbody tr:last-child {
      border-bottom: none;
    }

    .search-results-table td {
      padding: 14px 16px;
      font-size: 14px;
      color: #0f172a;
      vertical-align: middle;
    }

    .no-results {
      text-align: center;
      padding: 48px 20px;
      color: #64748b;
      font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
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
        <li><a href="search.php" class="nav-btn-primary"><i class="fas fa-search"></i> Search Students</a></li>
      </ul>
    </div>
  </nav>

  <header>
    <h1>Search Students</h1>
    <p style="margin: 12px 0 0 0; opacity: 0.9; font-size: 16px;">Find students by name, roll number, or email</p>
  </header>

  <form class="form-box" action="search.php" method="GET">
    <p>SEARCH</p>
    <label for="query">Search by Name, Roll Number, or Email:</label>
    <input type="text" id="query" name="query" placeholder="Enter keyword..." value="<?= $searchTerm ?>">
    <button type="submit">
      <i class="fas fa-search"></i> Search
    </button>
  </form>

  <?php if (!empty($students)): ?>
  <div class="search-results-card">
    <table class="search-results-table">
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
        <?php foreach ($students as $s): ?>
        <tr>
          <td><?= $s["Name"] ?></td>
          <td><?= $s["Age"] ?></td>
          <td><?= $s["Roll_number"] ?></td>
          <td><?= $s["Email"] ?></td>
          <td><?= $s["Phone"] ?></td>
          <td><?= isset($s["Department"]) && $s["Department"] != "" ? $s["Department"] : 'N/A' ?></td>
          <td><?= $s["id"] ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php elseif ($_SERVER["REQUEST_METHOD"] === "GET" && !empty($searchTerm)): ?>
  <div class="search-results-card">
    <div class="no-results">
      <p>No matching records found.</p>
    </div>
  </div>
  <?php endif; ?>
</body>
</html>
