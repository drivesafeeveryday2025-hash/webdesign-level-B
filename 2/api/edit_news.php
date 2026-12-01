<?php
include_once "../base.php";
foreach ($_POST['id'] ?? [] as $id) {
    $id = (int)$id;
    if (isset($_POST['del']) && in_array($id, $_POST['del'])) {
        $News->del($id);
    } else {
        $row = $News->find($id);
        if ($row) {
            $row['sh'] = (isset($_POST['sh']) && in_array($id, $_POST['sh'])) ? 1 : 0;
            $News->save($row);
        }
    }
}
to("../back.php?do=news");
?>
