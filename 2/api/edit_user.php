<?php
include_once "../base.php";
foreach ($_POST['del'] ?? [] as $id) {
    $User->del((int)$id);
}
to("../back.php?do=user");
?>
