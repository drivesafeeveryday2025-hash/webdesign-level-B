<?php
$table = $_GET['table'] ?? '';
$id = (int)($_GET['id'] ?? 0);
$labels = [
    'title' => ['更新網站標題圖片', '標題區圖片'],
    'mvim'  => ['更換動畫圖片', '動畫圖片'],
    'image' => ['更換校園映象圖片', '校園映象圖片'],
];
$info = $labels[$table] ?? ['更新圖片', '圖片'];
?>
<h3 class="cent"><?= $info[0] ?></h3>
<hr>
<form action="./api/upload.php" method="post" enctype="multipart/form-data">
    <table style="margin:auto;">
        <tr>
            <td><?= $info[1] ?>：</td>
            <td><input type="file" name="img" required></td>
        </tr>
    </table>
    <div class="cent" style="margin-top:15px;">
        <input type="hidden" name="table" value="<?= htmlspecialchars($table) ?>">
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="submit" value="更新" class="btn">
        <input type="reset" value="重置" class="btn">
    </div>
</form>
