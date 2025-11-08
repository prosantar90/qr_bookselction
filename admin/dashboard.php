<?php
require 'auth.php';
require 'functions.php';
// 🧩 Pagination settings
$limit = 20;
$page = isset($_GET['page']) && $_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// 🧩 Search filter
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$whereClause = "";
if ($search !== "") {
    $searchEsc = $conn->real_escape_string($search);
    $whereClause = "WHERE book_name LIKE '%$searchEsc%' OR brand LIKE '%$searchEsc%' OR qr_name LIKE '%$searchEsc%'";
}

// 🧩 Count total
$totalResult = $conn->query("SELECT COUNT(*) as total FROM books $whereClause");
$totalRows = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

// 🧩 Fetch records
$sql = "SELECT * FROM books $whereClause ORDER BY id DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard | Book Management</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <!-- 🟧 Header -->
  <header>
    <div class="logo">
<a href="<?= adminBaseUrl()?>">
   <img src="../assets/img/conceptionsindia-logo.png" alt="Company Logo">
    </a>
    </div>
    <h1>Book Management Dashboard</h1>
    <div class="top-actions">
      <a href="book_form.php">+ Add Book</a>
       <a onclick="show_form()" href="javascript:void(0)">+ Import Books</a>
      <a href="logout.php" class="logout">Logout</a>
    </div>
  </header>
  <div class="container">
    <!-- Two big navigation boxes: Books and Finishes -->
    <style>
     
    </style>

    <div class="overview-grid" role="list">
      <a class="nav-card" href="books.php" role="listitem" aria-labelledby="nav-books">
      <div class="nav-head">
        <div class="nav-avatar" aria-hidden="true">BK</div>
        <div class="nav-info">
        <h2 id="nav-books">Books</h2>
        <p>Manage your books: add, edit, import or delete entries.</p>
        </div>
      </div>

      <div class="nav-footer">
        <div class="nav-meta">
        <?php
          // show total books if available
          if (isset($totalRows)) {
          echo (int)$totalRows . ' total';
          } else {
          echo 'Manage books';
          }
        ?>
        </div>
        <div>
        <span class="nav-cta">Go to Books</span>
        </div>
      </div>
      </a>

      <a class="nav-card" href="finishes_list.php" role="listitem" aria-labelledby="nav-finishes">
      <div class="nav-head">
        <div class="nav-avatar" aria-hidden="true">FN</div>
        <div class="nav-info">
        <h2 id="nav-finishes">Finishes</h2>
          <p>View and configure finishes related to your books and products.</p>
        </div>
      </div>

      <div class="nav-footer">
        <div class="nav-meta">Open finishes</div>
        <div>
        <span class="nav-cta">Go to Finishes</span>
        </div>
      </div>
      </a>
    </div>
  </div>
</body>
</html>
