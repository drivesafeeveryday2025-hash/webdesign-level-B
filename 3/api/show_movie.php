<?php
include_once "../base.php";
$id = (int)($_POST['id'] ?? 0);
$row = $Movie->find($id);
if ($row) {
    $row['sh'] = ($row['sh'] + 1) % 2;
    $Movie->save($row);
}
?>
