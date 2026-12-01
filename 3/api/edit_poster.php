<?php
include_once "../base.php";
foreach ($_POST['id'] ?? [] as $idx => $id) {
    $id = (int)$id;
    if (isset($_POST['del']) && in_array($id, $_POST['del'])) {
        $Poster->del($id);
    } else {
        $row = $Poster->find($id);
        if ($row) {
            $row['name'] = $_POST['name'][$idx] ?? $row['name'];
            $row['sh'] = (isset($_POST['sh']) && in_array($id, $_POST['sh'])) ? 1 : 0;
            $row['ani'] = (int)($_POST['ani'][$idx] ?? $row['ani']);
            $Poster->save($row);
        }
    }
}
to("../back.php?do=poster");
?>
