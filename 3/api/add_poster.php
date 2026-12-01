<?php
include_once "../base.php";
if (isset($_FILES['poster']['tmp_name']) && is_uploaded_file($_FILES['poster']['tmp_name'])) {
    $filename = basename($_FILES['poster']['name']);
    move_uploaded_file($_FILES['poster']['tmp_name'], "../img/" . $filename);
    $rank = $Poster->max('rank') + 1;
    $Poster->save([
        'name' => $_POST['name'] ?? '',
        'img' => $filename,
        'sh' => 1,
        'rank' => $rank,
        'ani' => 1,
    ]);
}
to("../back.php?do=poster");
?>
