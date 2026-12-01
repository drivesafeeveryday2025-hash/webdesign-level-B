<?php
include_once "../base.php";
if (isset($_POST['id'])) {
    $row = $Type->find((int)$_POST['id']);
    if ($row) {
        $row['name'] = $_POST['name'] ?? $row['name'];
        $Type->save($row);
    }
} else {
    $Type->save([
        'name' => $_POST['name'] ?? '',
        'big_id' => (int)($_POST['big_id'] ?? 0),
    ]);
}
?>
