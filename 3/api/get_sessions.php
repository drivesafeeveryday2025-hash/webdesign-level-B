<?php
include_once "../base.php";
$id = (int)($_GET['id'] ?? 0);
$date = $_GET['date'] ?? date("Y-m-d");
$movie = $Movie->find($id);
if (!$movie) exit;

$nowHour = (int)date("G");
$startIdx = ($date === date("Y-m-d") && $nowHour >= 14) ? (int)floor(($nowHour - 12) / 2) + 1 : 1;

for ($i = $startIdx; $i <= 5; $i++) {
    if (!isset($sessionTimes[$i])) continue;
    $sess = $sessionTimes[$i];
    $booked = $Orders->sum('qt', ['movie' => $movie['name'], 'date' => $date, 'session' => $sess]);
    $remain = max(0, 20 - $booked);
    echo "<option value='$sess'>$sess 剩餘座位 $remain</option>";
}
?>
