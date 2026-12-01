<?php
include_once "../base.php";
$Mem->save([
    'name' => $_POST['name'] ?? '',
    'acc' => $_POST['acc'] ?? '',
    'pw' => $_POST['pw'] ?? '',
    'tel' => $_POST['tel'] ?? '',
    'addr' => $_POST['addr'] ?? '',
    'email' => $_POST['email'] ?? '',
    'regdate' => date("Y-m-d"),
]);
?>
