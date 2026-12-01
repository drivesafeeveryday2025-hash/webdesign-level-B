<?php
include_once "../base.php";
$id = (int)($_POST['id'] ?? 0);
$row = $Mem->find($id);
if ($row) {
    $row['name'] = $_POST['name'] ?? $row['name'];
    $row['email'] = $_POST['email'] ?? $row['email'];
    $row['addr'] = $_POST['addr'] ?? $row['addr'];
    $row['tel'] = $_POST['tel'] ?? $row['tel'];
    $Mem->save($row);
}
to("../back.php?do=mem");
?>
