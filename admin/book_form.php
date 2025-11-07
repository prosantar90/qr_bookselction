<?php
require 'auth.php';
require 'db.php';
require 'functions.php';

$id = $_GET['id'] ?? '';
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
    $photoPath = fullImageUrl($target);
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
<html>
<head>
  <title><?= $id ? 'Edit' : 'Add' ?> Book</title>
  <style>
    body { font-family: Arial; margin:40px; }
    input, button { display:block; margin:10px 0; padding:10px; width:300px; }
    img { margin-top:10px; max-height:100px; }
  </style>
</head>
<body>
  <h2><?= $id ? 'Edit' : 'Add' ?> Book</h2>
  <form method="POST" enctype="multipart/form-data">
    <input type="text" name="book_name" placeholder="Book Name" value="<?= htmlspecialchars($book['book_name']) ?>" required>
    <input type="text" name="brand" placeholder="Brand" value="<?= htmlspecialchars($book['brand']) ?>" required>
    <input type="text" name="vendor_name" placeholder="Vendor Name" value="<?= htmlspecialchars($book['vendor_name']) ?>">
    <input type="text" name="qr_name" placeholder="QR Name" value="<?= htmlspecialchars($book['qr_name']) ?>" required>
    <input type="file" name="book_photo">
    <?php if($book['book_photo']): ?>
      <img src="<?= $book['book_photo'] ?>">
    <?php endif; ?>
    <button type="submit"><?= $id ? 'Update' : 'Add' ?> Book</button>
  </form>
</body>
</html>
