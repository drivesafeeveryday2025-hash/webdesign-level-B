<?php
include_once "../base.php";
$table = $_POST['table'] ?? '';
$id = (int)($_POST['id'] ?? 0);
if ($table && $id) {
    $DB = new DB($table);
    $DB->del($id);
}
?>
