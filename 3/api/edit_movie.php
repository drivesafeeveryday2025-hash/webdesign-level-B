<?php
include_once "../base.php";
$id = (int)($_POST['id'] ?? 0);
$row = $Movie->find($id);
if ($row) {
    $row['name'] = $_POST['name'] ?? $row['name'];
    $row['level'] = (int)($_POST['level'] ?? $row['level']);
    $row['length'] = (int)($_POST['length'] ?? $row['length']);
    $row['ondate'] = ($_POST['year'] ?? date('Y')) . '-' . ($_POST['month'] ?? date('m')) . '-' . ($_POST['day'] ?? date('d'));
    $row['publish'] = $_POST['publish'] ?? $row['publish'];
    $row['director'] = $_POST['director'] ?? $row['director'];
    $row['intro'] = $_POST['intro'] ?? $row['intro'];

    if (isset($_FILES['trailer']['tmp_name']) && is_uploaded_file($_FILES['trailer']['tmp_name'])) {
        $row['trailer'] = basename($_FILES['trailer']['name']);
        move_uploaded_file($_FILES['trailer']['tmp_name'], "../img/" . $row['trailer']);
    }
    if (isset($_FILES['poster']['tmp_name']) && is_uploaded_file($_FILES['poster']['tmp_name'])) {
        $row['poster'] = basename($_FILES['poster']['name']);
        move_uploaded_file($_FILES['poster']['tmp_name'], "../img/" . $row['poster']);
    }
    $Movie->save($row);
}
to("../back.php?do=movie");
?>
