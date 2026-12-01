<?php
include_once "../base.php";
$type = $_POST['type'] ?? '';
$target = $_POST['target'] ?? '';
if ($type === 'date' && $target !== '') {
    $Orders->del(['date' => $target]);
} elseif ($type === 'movie' && $target !== '') {
    $Orders->del(['movie' => $target]);
}
?>
