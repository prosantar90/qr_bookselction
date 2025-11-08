<?php
require 'auth.php';
require 'functions.php';
// 🧩 Pagination settings
$limit = 10;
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

require_once 'inc/header.php';
?>

  <div class="container">
        <div class="import_form" style="display:none;">
        <form method="POST" enctype="multipart/form-data" id="importForm" action="functions.php">
                <h2>📘 Import Books with Images</h2>
                <p>Select your <strong>CSV file</strong> (qr_name, book_name, brand, vendor_name)</p>
                <input type="file" name="csv_file" required>
                <button name="upload">Upload Now</button>
                <p class="note">💡 Tip: Place book images in <code>/uploads/</code> folder.<br>
                Filenames must match the <strong>qr_name</strong> exactly (e.g. <code>RoyalCrown_LamPrt_SF.jpg</code>).</p>
            </form>
        </div>
    <!-- 🔍 Search Bar -->
    <form method="GET" class="search-box">
      <input type="text" name="search" placeholder="Search by book name, brand, or QR name..." value="<?= htmlspecialchars($search) ?>">
      <button type="submit">Search</button>
    </form>
    <!-- 📚 Table -->
    <table>
      <tr>
              <!-- <button type="submit" class="btn delete" onclick="return confirm('Delete selected books?') && checkSelected()">Delete Selected</button> -->

        <th> <input type="checkbox" id="select_all"></th>
        <th>ID</th>
        <th>Book Name</th>
        <th>Brand</th>
        <th>Vendor</th>
        <th>QR Name</th>
        <th>Image</th>
        <th>Actions</th>
      </tr>

      <?php if ($result->num_rows > 0): ?>
        <!-- Bulk delete form (posts array of ids to functions.php as delete_selected) -->
          <input type="hidden" name="delete_selected" value="1">
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td>
                <input type="checkbox" class="row_checkbox" name="delete_ids[]" value="<?= (int)$row['id'] ?>">
              </td>
              <td><?= (int)$row['id'] ?></td>
              <td><?= htmlspecialchars($row['book_name']) ?></td>
              <td><?= htmlspecialchars($row['brand']) ?></td>
              <td><?= htmlspecialchars($row['vendor_name']) ?></td>
              <td><?= htmlspecialchars($row['qr_name']) ?></td>
              <td>
                <?php if ($row['book_photo']): ?>
                  <img src="<?= htmlspecialchars($row['book_photo']) ?>" alt="Book Photo">
                <?php else: ?>
                  <em>No image</em>
                <?php endif; ?>
              </td>
              <td>
                <a href="book_form.php?view_id=<?= (int)$row['id'] ?>" class="btn edit">Edit</a>
                <a href="functions.php?id=<?= (int)$row['id'] ?>" class="btn delete" onclick="return confirm('Delete this book?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="8" style="text-align:center;">No books found</td></tr>
      <?php endif; ?>
    </table>

    <!-- 📄 Pagination -->
    <div class="pagination">
      <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>">⬅ Prev</a>
      <?php else: ?>
        <a class="disabled">⬅ Prev</a>
      <?php endif; ?>

      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" class="<?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
      <?php endfor; ?>

      <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>">Next ➡</a>
      <?php else: ?>
        <a class="disabled">Next ➡</a>
      <?php endif; ?>
    </div>
  </div>

  <script type="text/javascript">
    function show_form() {
      var form = document.querySelector('.import_form');
      form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }

      // Select / deselect all checkboxes
        // (function(){
        //   var selectAll = document.getElementById('select_all');
        //   if (!selectAll) return;
        //   selectAll.addEventListener('change', function() {
        //     var rows = document.querySelectorAll('.row_checkbox');
        //     for (var i = 0; i < rows.length; i++) rows[i].checked = this.checked;
        //   });
        // })();

        // function checkSelected() {
        //   var checkboxes = document.querySelectorAll('.row_checkbox');
        //   for (var checkbox of checkboxes) {
        //     if (checkbox.checked) {
        //       return true; // At least one checkbox is checked
        //     }
        //   }
        //   alert('Please select at least one book to delete.');
        //   return false; // No checkbox is checked
        // }

    </script>
</body>
</html>
