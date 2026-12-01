<?php
$row = $Admin->find((int)($_GET['id'] ?? 0));
if (!$row) { echo "<p class='ct'>查無管理員</p>"; return; }
$pr = @unserialize($row['pr']) ?: [];
?>
<h2 class="ct">修改管理員權限</h2>
<form action="./api/save_admin.php" method="post">
    <table class="all" style="width:75%; margin:auto;">
        <tr><td class="tt ct">帳號</td><td class="pp"><input type="text" name="acc" value="<?= htmlspecialchars($row['acc']) ?>" required></td></tr>
        <tr><td class="tt ct">密碼</td><td class="pp"><input type="password" name="pw" value="<?= htmlspecialchars($row['pw']) ?>" required></td></tr>
        <tr>
            <td class="tt ct">權限</td>
            <td class="pp">
                <?php
                $labels = [1 => '商品分類與管理', 2 => '訂單管理', 3 => '會員管理', 4 => '頁尾版權管理', 5 => '最新消息管理'];
                foreach ($labels as $k => $label):
                ?>
                    <div><label><input type="checkbox" name="pr[]" value="<?= $k ?>" <?= in_array($k, $pr) ? 'checked' : '' ?>> <?= $label ?></label></div>
                <?php endforeach; ?>
            </td>
        </tr>
    </table>
    <div class="ct" style="margin-top:12px;">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="submit" value="修改">
        <input type="reset" value="重置">
    </div>
</form>
