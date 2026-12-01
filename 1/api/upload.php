<?php
include_once "../base.php";
$table = $_POST['table'] ?? '';
$id = $_POST['id'] ?? 0;
if ($table && $id && isset($_FILES['img']['tmp_name']) && is_uploaded_file($_FILES['img']['tmp_name'])) {
    $DB = new DB($table);
    $row = $DB->find($id);
    if ($row) {
        $filename = basename($_FILES['img']['name']);
        move_uploaded_file($_FILES['img']['tmp_name'], "../img/" . $filename);
        $row['img'] = $filename;
        $DB->save($row);
    }
}
to("../back.php?do=$table");
?>
