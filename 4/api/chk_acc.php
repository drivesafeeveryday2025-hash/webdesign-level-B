<?php
include_once "../base.php";
$acc = $_POST['acc'] ?? '';
echo ($acc === 'admin') ? 1 : $Mem->count(['acc' => $acc]);
?>
