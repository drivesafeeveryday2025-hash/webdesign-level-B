<?php
include_once "../base.php";
$table = $_POST['table'] ?? '';
$id1 = (int)($_POST['id1'] ?? 0);
$id2 = (int)($_POST['id2'] ?? 0);
if ($table && $id1 && $id2) {
    $DB = new DB($table);
    $row1 = $DB->find($id1);
    $row2 = $DB->find($id2);
    if ($row1 && $row2) {
        $tmp = $row1['rank'];
        $row1['rank'] = $row2['rank'];
        $row2['rank'] = $tmp;
        $DB->save($row1);
        $DB->save($row2);
    }
}
?>
