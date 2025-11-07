<?php
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
header("Content-Security-Policy: default-src 'self'");
require_once 'admin/functions.php';
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die(json_encode(["error" => "Missing book ID."]));
}

// Sanitize input
$id = filter_var($_GET['id'], FILTER_SANITIZE_STRING);
// 1️⃣ Fetch book details using prepared statement
$bookSql = "SELECT * FROM books WHERE qr_name = ? LIMIT 1";
$stmt = $conn->prepare($bookSql);
$stmt->bind_param("s", $id);
$stmt->execute();
$bookResult = $stmt->get_result();

if ($bookResult->num_rows == 0) {
    die(json_encode(["error" => "Book not found."]));
}

$book = $bookResult->fetch_assoc();
$book['book_photo'] = fullImageUrl($book['book_photo']);
$book_id = $book['id'];

// 2️⃣ Fetch finishes for this book using prepared statement
$finishSql = "SELECT range_label, finish_name, price FROM book_finishes WHERE book_id = ? AND range_label IS NOT NULL 
  AND TRIM(range_label) <> ''   -- skip blank ranges
  ORDER BY range_label ASC";
$stmt = $conn->prepare($finishSql);
$stmt->bind_param("i", $book_id);
$stmt->execute();
$finishResult = $stmt->get_result();

$finishes = [];
while ($row = $finishResult->fetch_assoc()) {
    $finishes[] = array_map('htmlspecialchars', $row);
}

// Close database connection
$stmt->close();
$conn->close();

// 3️⃣ Send data as JSON
echo json_encode([
    "book" => array_map('htmlspecialchars', $book),
    "finishes" => $finishes
]);