<?php
include_once "../base.php";
$selectId = (int)($_GET['id'] ?? 0);
$today = date("Y-m-d");
$ondate = date("Y-m-d", strtotime("-2 days"));
$movies = $Movie->all(" WHERE `sh`='1' && `ondate` BETWEEN '$ondate' AND '$today'", " ORDER BY `rank`");
foreach ($movies as $m) {
    $selected = ($m['id'] == $selectId) ? 'selected' : '';
    echo "<option value='{$m['id']}' $selected>" . htmlspecialchars($m['name']) . "</option>";
}
?>
