<?php
include_once "../base.php";
if ((string)($_POST['ans'] ?? '') !== (string)($_SESSION['ans'] ?? '')) {
    echo 'ans_err';
    exit;
}
$table = $_POST['table'] ?? 'member';
$acc = $_POST['acc'] ?? '';
$pw = $_POST['pw'] ?? '';

if ($table === 'admin') {
    if ($Admin->count(['acc' => $acc, 'pw' => $pw]) > 0) {
        $_SESSION['admin'] = $acc;
        echo 'ok';
        exit;
    }
} else {
    if ($Mem->count(['acc' => $acc, 'pw' => $pw]) > 0) {
        $_SESSION['mem'] = $acc;
        echo 'ok';
        exit;
    }
}
echo 'err';
?>
