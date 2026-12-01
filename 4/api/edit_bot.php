<?php
include_once "../base.php";
$row = $Bot->find(1);
if ($row) {
    $row['bottom'] = $_POST['bottom'] ?? $row['bottom'];
    $Bot->save($row);
}
to("../back.php?do=bot");
?>
