<?php
include_once "../base.php";
$type = (int)($_GET['type'] ?? 1);
$rows = $News->all(['type' => $type, 'sh' => 1]);
foreach ($rows as $row) {
    echo "<p><a href='javascript:void(0)' onclick='getNews({$row['id']})'>" . htmlspecialchars($row['title']) . "</a></p>";
}
?>
