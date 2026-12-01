<?php
include_once "../base.php";
$table = $_POST['table'] ?? '';
if (!$table) to("../back.php");

$DB = new DB($table);
$data = [];

if (isset($_FILES['img']['tmp_name']) && is_uploaded_file($_FILES['img']['tmp_name'])) {
    $filename = basename($_FILES['img']['name']);
    move_uploaded_file($_FILES['img']['tmp_name'], "../img/" . $filename);
    $data['img'] = $filename;
}

switch ($table) {
    case 'title':
        $data['text'] = $_POST['text'] ?? '';
        $data['sh'] = 0;
        break;
    case 'ad':
    case 'news':
        $data['text'] = $_POST['text'] ?? '';
        $data['sh'] = 1;
        break;
    case 'mvim':
    case 'image':
        $data['sh'] = 1;
        break;
    case 'admin':
        $data['acc'] = $_POST['acc'] ?? '';
        $data['pw'] = $_POST['pw'] ?? '';
        break;
    case 'menu':
        $data['text'] = $_POST['text'] ?? '';
        $data['href'] = $_POST['href'] ?? '';
        $data['sh'] = 1;
        $data['main_id'] = 0;
        break;
}

$DB->save($data);
to("../back.php?do=$table");
?>
