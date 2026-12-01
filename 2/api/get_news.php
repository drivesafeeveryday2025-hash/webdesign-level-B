<?php
include_once "../base.php";
$id = (int)($_GET['id'] ?? 0);
$row = $News->find($id);
if ($row) {
    echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
    echo "<pre style='white-space:pre-wrap; font-family:inherit;'>" . htmlspecialchars($row['text']) . "</pre>";
}
?>
