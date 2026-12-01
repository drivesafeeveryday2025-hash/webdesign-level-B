<?php
include_once "../base.php";
$table = $_POST['table'] ?? '';
if (!$table) to("../back.php");

$DB = new DB($table);

foreach ($_POST['id'] ?? [] as $idx => $id) {
    if (isset($_POST['del']) && in_array($id, $_POST['del'])) {
        $DB->del($id);
        if ($table === 'menu') {
            $DB->del(['main_id' => $id]);
        }
    } else {
        $row = $DB->find($id);
        if (!$row) continue;

        switch ($table) {
            case 'title':
                $row['text'] = $_POST['text'][$idx] ?? $row['text'];
                $row['sh'] = (isset($_POST['sh']) && $_POST['sh'] == $id) ? 1 : 0;
                break;
            case 'ad':
            case 'news':
                $row['text'] = $_POST['text'][$idx] ?? $row['text'];
                $row['sh'] = (isset($_POST['sh']) && in_array($id, $_POST['sh'])) ? 1 : 0;
                break;
            case 'mvim':
            case 'image':
                $row['sh'] = (isset($_POST['sh']) && in_array($id, $_POST['sh'])) ? 1 : 0;
                break;
            case 'admin':
                $row['acc'] = $_POST['acc'][$idx] ?? $row['acc'];
                $row['pw'] = $_POST['pw'][$idx] ?? $row['pw'];
                break;
            case 'menu':
                $row['text'] = $_POST['text'][$idx] ?? $row['text'];
                $row['href'] = $_POST['href'][$idx] ?? $row['href'];
                $row['sh'] = (isset($_POST['sh']) && in_array($id, $_POST['sh'])) ? 1 : 0;
                break;
        }
        $DB->save($row);
    }
}

to("../back.php?do=$table");
?>
