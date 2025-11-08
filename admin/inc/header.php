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