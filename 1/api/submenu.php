<?php
include_once "../base.php";
$mainId = (int)($_POST['main_id'] ?? 0);

foreach ($_POST['id'] ?? [] as $idx => $id) {
    if (isset($_POST['del']) && in_array($id, $_POST['del'])) {
        $Menu->del($id);
    } else {
        $row = $Menu->find($id);
        if ($row) {
            $row['text'] = $_POST['text'][$idx] ?? $row['text'];
            $row['href'] = $_POST['href'][$idx] ?? $row['href'];
            $Menu->save($row);
        }
    }
}

if (!empty($_POST['add_text'])) {
    foreach ($_POST['add_text'] as $idx => $text) {
        if (trim($text) !== '') {
            $Menu->save([
                'text' => $text,
                'href' => $_POST['add_href'][$idx] ?? '',
                'sh' => 1,
                'main_id' => $mainId,
            ]);
        }
    }
}

to("../back.php?do=menu");
?>
