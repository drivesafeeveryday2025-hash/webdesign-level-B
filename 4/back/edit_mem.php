<?php
$row = $Mem->find((int)($_GET['id'] ?? 0));
if (!$row) { echo "<p class='ct'>查無會員</p>"; return; }
?>
<h2 class="ct">編輯會員資料</h2>
<form action="./api/edit_mem.php" method="post">
    <table class="all" style="width:80%; margin:auto;">
        <tr><td class="tt ct">帳號</td><td class="pp"><?= htmlspecialchars($row['acc']) ?></td></tr>
        <tr><td class="tt ct">密碼</td><td class="pp"><?= str_repeat('*', strlen($row['pw'])) ?></td></tr>
        <tr><td class="tt ct">姓名</td><td class="pp"><input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required></td></tr>
        <tr><td class="tt ct">電子信箱</td><td class="pp"><input type="text" name="email" value="<?= htmlspecialchars($row['email']) ?>" required></td></tr>
        <tr><td class="tt ct">地址</td><td class="pp"><input type="text" name="addr" value="<?= htmlspecialchars($row['addr']) ?>" style="width:90%;" required></td></tr>
        <tr><td class="tt ct">電話</td><td class="pp"><input type="text" name="tel" value="<?= htmlspecialchars($row['tel']) ?>" required></td></tr>
    </table>
    <div class="ct" style="margin-top:12px;">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="submit" value="修改">
        <input type="reset" value="重置">
        <button type="button" onclick="lo('?do=mem')">取消</button>
    </div>
</form>
