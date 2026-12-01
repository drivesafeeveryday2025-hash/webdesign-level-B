<div>
    <p class="t cent">管理者帳號管理</p>
    <form method="post" action="./api/edit.php">
        <table class="back-table">
            <tr class="yel">
                <td width="40%">帳號</td>
                <td width="40%">密碼</td>
                <td width="20%">刪除</td>
            </tr>
            <?php foreach ($Admin->all() as $row): ?>
                <tr>
                    <td><input type="text" name="acc[]" value="<?= htmlspecialchars($row['acc']) ?>"></td>
                    <td><input type="password" name="pw[]" value="<?= htmlspecialchars($row['pw']) ?>"></td>
                    <td><input type="checkbox" name="del[]" value="<?= $row['id'] ?>"></td>
                    <input type="hidden" name="id[]" value="<?= $row['id'] ?>">
                </tr>
            <?php endforeach; ?>
        </table>
        <table width="100%" style="margin-top:20px;">
            <tr>
                <td width="200px"><input type="button" onclick="op('#cover','#cvr','./modal/admin.php')" value="新增管理者帳號"></td>
                <td class="cent">
                    <input type="hidden" name="table" value="admin">
                    <input type="submit" value="修改確定" class="btn">
                    <input type="reset" value="重置" class="btn">
                </td>
            </tr>
        </table>
    </form>
</div>
