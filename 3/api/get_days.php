<?php
include_once "../base.php";
$id = (int)($_GET['id'] ?? 0);
$movie = $Movie->find($id);
if (!$movie) exit;

$today = strtotime(date("Y-m-d"));
$ondate = strtotime($movie['ondate']);
for ($i = 0; $i < 3; $i++) {
    $day = strtotime("+$i days", $ondate);
    if ($day >= $today) {
        $dStr = date("Y-m-d", $day);
        echo "<option value='$dStr'>$dStr</option>";
    }
}
?>
