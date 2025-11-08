<?php
require 'db.php';
// ✅ Create base URL dynamically
function baseUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'];

    // Remove /admin or any subfolder beyond /qr/
    $path = $_SERVER['PHP_SELF'];
    $basePath = preg_replace('#/admin.*#', '', dirname($path));

    return rtrim($protocol . $host . $basePath, '/') . '/';
}

function adminBaseUrl() {
    return baseUrl() . 'admin/dashboard.php';
}

// ✅ Create full URL for uploaded image
function fullImageUrl($fileName) {
    if (empty($fileName)) return null;
    
    // If image already contains full URL (e.g. from external link), keep it
    if (preg_match('/^https?:\/\//', $fileName)) {
        return $fileName;
    }

    // Otherwise, prepend your server base URL
    return baseUrl() . "uploads/" . basename($fileName);
}

if (isset($_GET['id']) || isset($_GET['ids'])) {
    // Accept single id, comma-separated ids, or ids[] array
    $rawIds = [];
    if (isset($_GET['ids']) && is_array($_GET['ids'])) {
        $rawIds = $_GET['ids'];
    } elseif (isset($_GET['id'])) {
        $idParam = $_GET['id'];
        if (is_array($idParam)) {
            $rawIds = $idParam;
        } else {
            $rawIds = (strpos($idParam, ',') !== false) ? explode(',', $idParam) : [$idParam];
        }
    }

    // Normalize and filter ids
    $ids = array_values(array_filter(array_map('intval', $rawIds), function ($v) {
        return $v > 0;
    }));

    if (empty($ids)) {
        header("Location: books.php");
        exit;
    }

    $deletedCount = 0;
    $uploadsDir = realpath(__DIR__ . '/../uploads');

    foreach ($ids as $id) {
        // Fetch stored image path
        $stmt = $conn->prepare("SELECT book_photo FROM books WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($book_photo);
        $found = $stmt->fetch();
        $stmt->close();

        if ($found) {
            // Remove image file if present
            if (!empty($book_photo) && $uploadsDir) {
                $path = parse_url($book_photo, PHP_URL_PATH) ?: $book_photo;
                $filename = basename($path);
                $filePath = $uploadsDir . DIRECTORY_SEPARATOR . $filename;

                if (realpath($filePath) && strpos(realpath($filePath), $uploadsDir) === 0 && is_file($filePath)) {
                    @unlink($filePath);
                }
            }

            // Delete DB record
            $del = $conn->prepare("DELETE FROM books WHERE id = ?");
            $del->bind_param("i", $id);
            $del->execute();
            if ($del->affected_rows > 0) {
                $deletedCount++;
            }
            $del->close();
        }
    }

    if ($deletedCount > 0) {
        $plural = $deletedCount > 1 ? 'books' : 'book';
        echo "<div style='background:#d4edda;padding:15px;border-radius:5px;color:#155724;margin:20px 0;'>
                ✅ Deleted {$deletedCount} {$plural} successfully.
              </div>";
    }

    header("Refresh:2; url=books.php");
    exit;
}


function detectImage($qr_name) {
    $folder = "../uploads/";
    $extensions = ['jpg', 'jpeg', 'png', 'webp'];
    foreach ($extensions as $ext) {
        $filePath = $folder . $qr_name . "." . $ext;
        if (file_exists($filePath)) {
            return fullImageUrl("uploads/" . basename($filePath));
        }
    }
    return null;
}

if (isset($_POST['upload'])) {
    $file = $_FILES['csv_file']['tmp_name'];
    if (($handle = fopen($file, "r")) !== FALSE) {
        fgetcsv($handle); // skip header
        $count = 0;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            [$book_name, $brand, $vendor_name, $qr_name] = $data;
            $book_photo = detectImage(trim($qr_name));
            $stmt = $conn->prepare("INSERT INTO books (qr_name, book_name, brand, vendor_name, book_photo) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $qr_name, $book_name, $brand, $vendor_name, $book_photo);
            $stmt->execute();
            $count++;
        }
        fclose($handle);
        echo "<div style='background:#d4edda;padding:15px;border-radius:5px;color:#155724;margin:20px 0;'>
                ✅ Successfully imported $count books with images (where found).
              </div>";
        header("Refresh:2; url=dashboard.php");
    }
}