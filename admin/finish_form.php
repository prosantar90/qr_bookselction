<?php
require 'auth.php';
require 'db.php';
require 'functions.php';

// ✅ Get books for dropdown
$books = $conn->query("SELECT id, book_name, brand FROM books ORDER BY book_name ASC");

if (isset($_POST['save_finishes'], $_POST['book_id'], $_POST['range_label'], $_POST['finish_name'])) {
    $book_id = (int) $_POST['book_id'];
    $ranges = $_POST['range_label'];
    $finishes = $_POST['finish_name'];
    $prices = isset($_POST['price']) && is_array($_POST['price']) ? $_POST['price'] : [];

    $count = max(count($ranges), count($finishes));

    for ($i = 0; $i < $count; $i++) {
        if (!isset($ranges[$i]) || !isset($finishes[$i])) continue;
        $range = trim($ranges[$i]);
        $finish = trim($finishes[$i]);
        if ($range === '' || $finish === '') continue;

        $price_raw = isset($prices[$i]) ? $prices[$i] : null;
        $price = ($price_raw === '' || $price_raw === null) ? null : (is_numeric($price_raw) ? $price_raw + 0 : null);

        if ($price === null) {
            $stmt = $conn->prepare("INSERT INTO book_finishes (book_id, range_label, finish_name) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $book_id, $range, $finish);
        } else {
            $stmt = $conn->prepare("INSERT INTO book_finishes (book_id, range_label, finish_name, price) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("issd", $book_id, $range, $finish, $price);
        }
        $stmt->execute();
        $stmt->close();
    }

    header("Location: finishes_list.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Multiple Finishes</title>
<link rel="stylesheet" href="assets/css/finish_form.css">
</head>
<body>

<header>
  <div class="logo">
      <a href="<?= adminBaseUrl()?>">
   <img src="../assets/img/conceptionsindia-logo.png" alt="Company Logo">
    </a>
  </div>
  <h1>Add Multiple Finishes</h1>
  <a href="finishes_list.php" class="back">⬅ Back</a>
</header>

<div class="container">
  <h2>🎨 Add Finishes to a Book</h2>

  <form method="POST">
    <label>Select Book</label>
    <select name="book_id" required>
      <option value="">-- Select Book --</option>
      <?php while($book = $books->fetch_assoc()): ?>
        <option value="<?= $book['id'] ?>">
          <?= htmlspecialchars($book['book_name']) ?> (<?= htmlspecialchars($book['brand']) ?>)
        </option>
      <?php endwhile; ?>
    </select>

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
        <tr>
          <td><input type="text" name="range_label[]" placeholder="e.g. 1 Star" required></td>
          <td><input type="text" name="finish_name[]" placeholder="e.g. SF" required></td>
          <td><input type="number" name="price[]" placeholder="1250"></td>
          <td><button type="button" class="remove-row">🗑️</button></td>
        </tr>
      </tbody>
    </table>

    <button type="button" class="add-row">+ Add Another Finish</button>
    <button name="save_finishes" type="submit" class="save">💾 Save All Finishes</button>
  </form>
</div>

<footer>
  &copy; <?= date('Y') ?> Conceptions India | Finish Management System
</footer>

<script>
document.querySelector('.add-row').addEventListener('click', () => {
  const table = document.querySelector('#finishesTable tbody');
  const newRow = document.createElement('tr');
  newRow.innerHTML = `
    <td><input type="text" name="range_label[]" placeholder="e.g. 1 Star" required></td>
    <td><input type="text" name="finish_name[]" placeholder="e.g. SF" required></td>
    <td><input type="number" name="price[]" placeholder="1250"></td>
    <td><button type="button" class="remove-row">🗑️</button></td>
  `;
  table.appendChild(newRow);
});

document.addEventListener('click', function(e) {
  if (e.target.classList.contains('remove-row')) {
    e.target.closest('tr').remove();
  }
});
</script>
</body>
</html>
