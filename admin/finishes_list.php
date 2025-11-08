<?php
require 'auth.php';
require 'db.php';
require 'functions.php';

// Fetch all books for dropdown filter
$booksList = $conn->query("SELECT id, book_name, brand FROM books ORDER BY book_name ASC");
$filterBook = $_GET['book_id'] ?? '';
$sql = "SELECT f.*, b.book_name, b.brand, b.id AS book_id
        FROM book_finishes f 
        JOIN books b ON f.book_id = b.id";

if ($filterBook) {
    $sql .= " WHERE b.id = " . intval($filterBook);
}

$sql .= " ORDER BY b.book_name ASC, f.range_label ASC";
$result = $conn->query($sql);

$finishes = [];
while ($row = $result->fetch_assoc()) {
  $finishes[$row['book_name'] . ' (' . $row['brand'] . ')'][] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Finishes List</title>
<link rel="stylesheet" href="assets/css/finishes_list.css">
<script>
function filterFinishes() {
  let input = document.getElementById("searchInput").value.toLowerCase();
  let blocks = document.querySelectorAll(".book-block");
  blocks.forEach(block => {
    let match = block.textContent.toLowerCase().includes(input);
    block.style.display = match ? "" : "none";
  });
}

function filterByBook() {
  const book = document.getElementById('bookSelect').value;
  window.location = book ? '?book_id=' + book : 'finishes_list.php';
}

// Limit to 2 books with toggle
document.addEventListener('DOMContentLoaded', () => {
  const blocks = document.querySelectorAll('.book-block');
  const showMoreBtn = document.getElementById('showMoreBtn');
  if (blocks.length > 2) {
    blocks.forEach((block, index) => {
      if (index >= 2) block.style.display = 'none';
    });
    showMoreBtn.style.display = 'block';
  }
});

function toggleBooks() {
  const blocks = document.querySelectorAll('.book-block');
  const btn = document.getElementById('showMoreBtn');
  let hidden = Array.from(blocks).some(block => block.style.display === 'none');
  blocks.forEach(block => block.style.display = hidden ? '' : (Array.from(blocks).indexOf(block) >= 2 ? 'none' : ''));
  btn.textContent = hidden ? 'Show Less' : 'Show More';
}
</script>
</head>
<body>
<header>
  <div class="logo">
    <a href="<?= adminBaseUrl()?>">
   <img src="../assets/img/conceptionsindia-logo.png" alt="Company Logo">
    </a>
  </div>
  <h1>Finishes Management</h1>
  <a href="finish_form.php" class="btn">+ Add Finishes</a>
</header>

<div class="container">
  <h2>🎨 All Finishes</h2>
  <div class="filters">
    <select id="bookSelect" onchange="filterByBook()">
      <option value="">-- Filter by Book --</option>
      <?php while($b = $booksList->fetch_assoc()): ?>
        <option value="<?= $b['id'] ?>" <?= ($b['id'] == $filterBook ? 'selected' : '') ?>>
          <?= htmlspecialchars($b['book_name']) ?> (<?= htmlspecialchars($b['brand']) ?>)
        </option>
      <?php endwhile; ?>
    </select>
    <input type="text" id="searchInput" onkeyup="filterFinishes()" placeholder="🔍 Search finishes...">
  </div>

  <?php if (empty($finishes)): ?>
    <p>No finishes found.</p>
  <?php else: ?>
    <?php foreach ($finishes as $bookTitle => $rows): 
      $bookId = $rows[0]['book_id']; ?>
      <div class="book-block">
        <div class="book-title">
          <span><?= htmlspecialchars($bookTitle) ?></span>
          <a href="finishes_edit.php?book_id=<?= $bookId ?>">✏️ Edit All</a>
        </div>
        <table>
          <thead>
            <tr>
              <th>Range</th>
              <th>Finish Name</th>
              <th>Price</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row['range_label']) ?></td>
                <td><?= htmlspecialchars($row['finish_name']) ?></td>
                <td><?= $row['price'] ? "₹" . number_format($row['price']) : "-" ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <div class="show-more">
    <button id="showMoreBtn" style="display:none;" onclick="toggleBooks()">Show More</button>
  </div>
</div>

<footer>
  &copy; <?= date('Y') ?> Conceptions India | Finish Management System
</footer>

</body>
</html>
