<?php
require 'auth.php';
// require 'db.php';
require 'functions.php';
$id = $_GET['view_id'] ?? '';
$book = ['book_name'=>'','brand'=>'','vendor_name'=>'','qr_name'=>'','book_photo'=>''];

if ($id) {
  $res = $conn->query("SELECT * FROM books WHERE id=$id");
  if ($res->num_rows) $book = $res->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $book_name = $_POST['book_name'];
  $brand = $_POST['brand'];
  $vendor_name = $_POST['vendor_name'];
  $qr_name = $_POST['qr_name'];

  $photoPath = $book['book_photo'];
  if (!empty($_FILES['book_photo']['name'])) {
    $fileName = time().'_'.basename($_FILES['book_photo']['name']);
    $target = "../uploads/".$fileName;
    move_uploaded_file($_FILES['book_photo']['tmp_name'], $target);
    $photoPath = fullImageUrl($fileName);
  }

  if ($id) {
    $stmt = $conn->prepare("UPDATE books SET book_name=?, brand=?, vendor_name=?, qr_name=?, book_photo=? WHERE id=?");
    $stmt->bind_param("sssssi", $book_name, $brand, $vendor_name, $qr_name, $photoPath, $id);
    $stmt->execute();
  } else {
    $stmt = $conn->prepare("INSERT INTO books (book_name, brand, vendor_name, qr_name, book_photo) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssss", $book_name, $brand, $vendor_name, $qr_name, $photoPath);
    $stmt->execute();
  }

  header("Location: dashboard.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $id ? 'Edit' : 'Add' ?> Book</title>
<link rel="stylesheet" href="assets/css/book.css">

</head>
<body>
  <!-- Header -->
  <header>
    <div class="logo">
      <img src="../assets/img/conceptionsindia-logo.png" alt="Company Logo">
    </div>
    <h1><?= $id ? 'Edit Book' : 'Add New Book' ?></h1>
    <a href="books.php" class="back">⬅ Back</a>
  </header>

  <!-- Form Container -->
  <div class="container">
    <h2><?= $id ? 'Edit Book Details' : 'Add Book Details' ?></h2>

   <form method="POST" enctype="multipart/form-data">
  <div class="form-group">
    <label for="book_name">Book Name</label>
    <input type="text" id="book_name" name="book_name" value="<?= htmlspecialchars($book['book_name']) ?>" required>
  </div>

  <div class="form-group">
    <label for="brand">Brand</label>
    <input type="text" id="brand" name="brand" value="<?= htmlspecialchars($book['brand']) ?>" required>
  </div>

  <div class="form-group">
    <label for="vendor_name">Vendor Name</label>
    <input type="text" id="vendor_name" name="vendor_name" value="<?= htmlspecialchars($book['vendor_name']) ?>">
  </div>

  <div class="form-group">
    <label for="qr_name">QR Name</label>
    <input type="text" id="qr_name" name="qr_name" value="<?= htmlspecialchars($book['qr_name']) ?>" required>
  </div>

  <div class="form-group">
    <label for="book_photo">Book Photo</label>
    <input type="file" id="book_photo" name="book_photo">
    <?php if($book['book_photo']): ?>
      <div class="image-preview">
        <img src="<?= $book['book_photo'] ?>" alt="Book Photo">
      </div>
    <?php endif; ?>
  </div>

  <button type="submit"><?= $id ? 'Update Book' : 'Add Book' ?></button>
</form>
  </div>
  <footer>
    &copy; <?= date('Y') ?> Conceptions India | Book Management System
  </footer>
</body>
</html>
