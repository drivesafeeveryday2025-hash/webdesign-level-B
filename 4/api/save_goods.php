<?php
include_once "../base.php";
$data = [
    'name' => $_POST['name'] ?? '',
    'price' => (int)($_POST['price'] ?? 0),
    'stock' => (int)($_POST['stock'] ?? 0),
    'spec' => $_POST['spec'] ?? '',
    'intro' => $_POST['intro'] ?? '',
    'big' => (int)($_POST['big'] ?? 0),
    'mid' => (int)($_POST['mid'] ?? 0),
];
if (isset($_POST['id']) && (int)$_POST['id'] > 0) {
    $old = $Goods->find((int)$_POST['id']);
    if ($old) {
        $data['id'] = $old['id'];
        $data['no'] = $old['no'];
        $data['img'] = $old['img'];
        $data['sh'] = $old['sh'];
    }
} else {
    $data['no'] = sprintf("%06d", rand(100000, 999999));
    $data['img'] = '0403.jpg';
    $data['sh'] = 1;
}

if (isset($_FILES['img']['tmp_name']) && is_uploaded_file($_FILES['img']['tmp_name'])) {
    $filename = basename($_FILES['img']['name']);
    move_uploaded_file($_FILES['img']['tmp_name'], "../img/" . $filename);
    $data['img'] = $filename;
}

$Goods->save($data);
to("../back.php?do=th");
?>
