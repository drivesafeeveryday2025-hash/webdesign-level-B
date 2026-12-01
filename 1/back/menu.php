<div>
    <p class="t cent">選單管理</p>
    <form method="post" action="./api/edit.php">
        <table class="back-table">
            <tr class="yel">
                <td width="30%">主選單名稱</td>
                <td width="30%">選單連結網址</td>
                <td width="10%">次選單數</td>
                <td width="10%">顯示</td>
                <td width="10%">刪除</td>
                <td></td>
            </tr>
            <?php foreach ($Menu->all(['main_id' => 0]) as $row): ?>
                <tr>
                    <td><input type="text" name="text[]" value="<?= htmlspecialchars($row['text']) ?>"></td>
                    <td><input type="text" name="href[]" value="<?= htmlspecialchars($row['href']) ?>"></td>
                    <td><?= $Menu->count(['main_id' => $row['id']]) ?></td>
                    <td><input type="checkbox" name="sh[]" value="<?= $row['id'] ?>" <?= $row['sh'] == 1 ? 'checked' : '' ?>></td>
                    <td><input type="checkbox" name="del[]" value="<?= $row['id'] ?>"></td>
                    <td><input type="button" value="編輯次選單" onclick="op('#cover','#cvr','./modal/submenu.php?id=<?= $row['id'] ?>')"></td>
                    <input type="hidden" name="id[]" value="<?= $row['id'] ?>">
                </tr>
            <?php endforeach; ?>
        </table>
        <table width="100%" style="margin-top:20px;">
            <tr>
                <td width="200px"><input type="button" onclick="op('#cover','#cvr','./modal/menu.php')" value="新增主選單"></td>
                <td class="cent">
                    <input type="hidden" name="table" value="menu">
                    <input type="submit" value="修改確定" class="btn">
                    <input type="reset" value="重置" class="btn">
                </td>
            </tr>
        </table>
    </form>
</div>
