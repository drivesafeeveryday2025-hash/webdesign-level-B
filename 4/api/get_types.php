<?php
include_once "../base.php";
$bigId = (int)($_GET['big_id'] ?? 0);
$rows = $Type->all(['big_id' => $bigId]);
foreach ($rows as $r) {
    echo "<option value='{$r['id']}'>" . htmlspecialchars($r['name']) . "</option>";
}
?>
