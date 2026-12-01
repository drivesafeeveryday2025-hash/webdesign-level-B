<?php
include_once "../base.php";
$pr = array_map('intval', $_POST['pr'] ?? []);
$data = [
    'acc' => $_POST['acc'] ?? '',
    'pw' => $_POST['pw'] ?? '',
    'pr' => serialize($pr),
];
if (!empty($_POST['id'])) {
    $data['id'] = (int)$_POST['id'];
}
$Admin->save($data);
to("../back.php?do=admin");
?>
