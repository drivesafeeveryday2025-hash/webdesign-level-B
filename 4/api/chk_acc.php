<?php
include_once "../base.php";
echo $Mem->count(['acc' => $_POST['acc'] ?? '']);
?>
