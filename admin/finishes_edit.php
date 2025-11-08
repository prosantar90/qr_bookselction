<?php
require 'auth.php';
require 'db.php';
require 'functions.php'

;

$book_id = $_GET['book_id'] ?? '';
if (!$book_id) {
  header("Location: finishes_list.php");
  exit;
}

// Get book info
$bookQuery = $conn->prepare("SELECT book_name, brand FROM books WHERE id = ?");
$bookQuery->bind_param("i", $book_id);
$bookQuery->execute();
$bookQuery->bind_result($book_name, $brand);
$bookQuery->fetch();
$bookQuery->close();

if (!$book_name) {
  echo "❌ Invalid book selected.";
  exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Delete existing finishes for this book
  $conn->query("DELETE FROM book_finishes WHERE book_id = $book_id");

  // Insert new finishes
  $ranges = $_POST['range_label'];
  $finishes = $_POST['finish_name'];
  $prices = $_POST['price'];

  for ($i = 0; $i < count($finishes); $i++) {
    if (empty($finishes[$i]) || empty($ranges[$i])) continue;
    $range = trim($ranges[$i]);
    $finish = trim($finishes[$i]);
    $price = $prices[$i] ?: null;

    $stmt = $conn->prepare("INSERT INTO book_finishes (book_id, range_label, finish_name, price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("issi", $book_id, $range, $finish, $price);
    $stmt->execute();
  }

  header("Location: finishes_list.php");
  exit;
}

// Fetch all finishes for this book
$res = $conn->query("SELECT * FROM book_finishes WHERE book_id = $book_id ORDER BY range_label ASC");
$finishes = $res->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Finishes - <?= htmlspecialchars($book_name) ?></title>
<link rel="stylesheet" href="assets/css/finish_form.css">
</head>
<body>

<header>
  <div class="logo">
      <a href="<?= adminBaseUrl()?>">
   <img src="../assets/img/conceptionsindia-logo.png" alt="Company Logo">
    </a>
  </div>
  <h1>Edit Finishes - <?= htmlspecialchars($book_name) ?> (<?= htmlspecialchars($brand) ?>)</h1>
  <a href="finishes_list.php" class="back">⬅ Back</a>
</header>

<div class="container">
  <h2>Update Finishes for <?= htmlspecialchars($book_name) ?></h2>

  <form method="POST">
    <table id="finishesTable">
      <thead>
        <tr>
          <th>Range Label</th>
          <th>Finish Name</th>
          <th>Price (₹)</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($finishes): ?>
          <?php foreach ($finishes as $f): ?>
            <tr>
              <td><input type="text" name="range_label[]" value="<?= htmlspecialchars($f['range_label']) ?>" required></td>
              <td><input type="text" name="finish_name[]" value="<?= htmlspecialchars($f['finish_name']) ?>" required></td>
              <td><input type="number" name="price[]" value="<?= htmlspecialchars($f['price']) ?>"></td>
              <td><button type="button" class="remove-row">🗑️</button></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td><input type="text" name="range_label[]" placeholder="1 Star" required></td>
            <td><input type="text" name="finish_name[]" placeholder="SF" required></td>
            <td><input type="number" name="price[]" placeholder="1250"></td>
            <td><button type="button" class="remove-row">🗑️</button></td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <button type="button" class="add-row">+ Add Another Finish</button>
    <br><br>
    <button type="submit" class="save">💾 Save All Changes</button>
  </form>
</div>

<footer>
  &copy; <?= date('Y') ?> Conceptions India | Finish Management System
</footer>

<script>
document.querySelector('.add-row').addEventListener('click', () => {
  const tbody = document.querySelector('#finishesTable tbody');
  const tr = document.createElement('tr');
  tr.innerHTML = `
    <td><input type="text" name="range_label[]" placeholder="1 Star" required></td>
    <td><input type="text" name="finish_name[]" placeholder="SF" required></td>
    <td><input type="number" name="price[]" placeholder="1250"></td>
    <td><button type="button" class="remove-row">🗑️</button></td>
  `;
  tbody.appendChild(tr);
});

document.addEventListener('click', function(e) {
  if (e.target.classList.contains('remove-row')) {
    e.target.closest('tr').remove();
  }
});
</script>

</body>
</html>
