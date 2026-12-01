<?php
include_once "../base.php";
$id = (int)($_POST['id'] ?? 0);
$row = $Goods->find($id);
if ($row) {
    $row['sh'] = (int)($_POST['sh'] ?? 0);
    $Goods->save($row);
}
?>
