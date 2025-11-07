<?php
require 'auth.php';
require 'db.php';
$result = $conn->query("SELECT * FROM books ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <style>
    body { font-family: Arial; margin:40px; }
    table { border-collapse: collapse; width:100%; }
    th, td { border:1px solid #ccc; padding:8px; text-align:left; }
    a { text-decoration:none; padding:6px 10px; background:#007bff; color:white; border-radius:4px; }
    .logout { float:right; background:#dc3545; }
  </style>
</head>
<body>
  <h2>📚 Book Management</h2>
  <a href="book_form.php">+ Add Book</a>
  <a href="logout.php" class="logout">Logout</a>
  <table>
    <tr>
      <th>ID</th><th>Book Name</th><th>Brand</th><th>Vendor</th><th>QR Name</th><th>Image</th><th>Actions</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['book_name']) ?></td>
        <td><?= htmlspecialchars($row['brand']) ?></td>
        <td><?= htmlspecialchars($row['vendor_name']) ?></td>
        <td><?= htmlspecialchars($row['qr_name']) ?></td>
        <td><img src="<?= $row['book_photo'] ?>" width="60"></td>
        <td>
          <a href="book_form.php?id=<?= $row['id'] ?>">Edit</a>
          <a href="book_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this book?')" style="background:#dc3545;">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
