<?php
include_once "../base.php";
if (!isset($_SESSION['mem']) || empty($_SESSION['cart'])) {
    to("../index.php");
}
$no = date("Ymd") . sprintf("%06d", rand(100000, 999999));
$Ord->save([
    'no' => $no,
    'acc' => $_SESSION['mem'],
    'name' => $_POST['name'] ?? '',
    'email' => $_POST['email'] ?? '',
    'addr' => $_POST['addr'] ?? '',
    'tel' => $_POST['tel'] ?? '',
    'total' => (int)($_POST['total'] ?? 0),
    'cart' => serialize($_SESSION['cart']),
    'orddate' => date("Y-m-d"),
]);
unset($_SESSION['cart']);
to("../index.php");
?>
