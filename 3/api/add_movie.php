<?php
include_once "../base.php";
$data = [
    'name' => $_POST['name'] ?? '',
    'level' => (int)($_POST['level'] ?? 1),
    'length' => (int)($_POST['length'] ?? 90),
    'ondate' => ($_POST['year'] ?? date('Y')) . '-' . ($_POST['month'] ?? date('m')) . '-' . ($_POST['day'] ?? date('d')),
    'publish' => $_POST['publish'] ?? '',
    'director' => $_POST['director'] ?? '',
    'intro' => $_POST['intro'] ?? '',
    'rank' => $Movie->max('rank') + 1,
    'sh' => 1,
    'trailer' => '',
    'poster' => '',
];
if (isset($_FILES['trailer']['tmp_name']) && is_uploaded_file($_FILES['trailer']['tmp_name'])) {
    $data['trailer'] = basename($_FILES['trailer']['name']);
    move_uploaded_file($_FILES['trailer']['tmp_name'], "../img/" . $data['trailer']);
}
if (isset($_FILES['poster']['tmp_name']) && is_uploaded_file($_FILES['poster']['tmp_name'])) {
    $data['poster'] = basename($_FILES['poster']['name']);
    move_uploaded_file($_FILES['poster']['tmp_name'], "../img/" . $data['poster']);
}
$Movie->save($data);
to("../back.php?do=movie");
?>
