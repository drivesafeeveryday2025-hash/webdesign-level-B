<?php
include_once "../base.php";
$mainId = (int)($_GET['id'] ?? 0);
$subs = $Menu->all(['main_id' => $mainId]);
?>
<h3 class="cent">編輯次選單</h3>
<hr>
<form action="./api/submenu.php" method="post">
    <table id="sub" style="margin:auto; width:90%;">
        <tr>
            <th>次選單名稱</th>
            <th>次選單連結網址</th>
            <th>刪除</th>
        </tr>
        <?php foreach ($subs as $sub): ?>
            <tr>
                <td><input type="text" name="text[]" value="<?= htmlspecialchars($sub['text']) ?>"></td>
                <td><input type="text" name="href[]" value="<?= htmlspecialchars($sub['href']) ?>"></td>
                <td class="cent"><input type="checkbox" name="del[]" value="<?= $sub['id'] ?>"></td>
                <input type="hidden" name="id[]" value="<?= $sub['id'] ?>">
            </tr>
        <?php endforeach; ?>
    </table>
    <div class="cent" style="margin-top:15px;">
        <input type="hidden" name="main_id" value="<?= $mainId ?>">
        <input type="submit" value="修改確定" class="btn">
        <input type="reset" value="重置" class="btn">
        <input type="button" value="更多次選單" class="btn" onclick="moreSub()">
    </div>
</form>
