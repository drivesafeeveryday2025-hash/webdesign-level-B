<?php
include_once "../base.php";
$table = $_POST['table'] ?? '';
if (!$table) to("../back.php");

$DB = new DB($table);
$row = $DB->find(1);
if ($row && isset($_POST[$table])) {
    $row[$table] = $_POST[$table];
    $DB->save($row);
}
to("../back.php?do=$table");
?>
