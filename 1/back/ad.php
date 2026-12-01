<div>
    <p class="t cent">動態文字廣告管理</p>
    <form method="post" action="./api/edit.php">
        <table class="back-table">
            <tr class="yel">
                <td width="68%">動態文字廣告</td>
                <td width="10%">顯示</td>
                <td width="10%">刪除</td>
            </tr>
            <?php foreach ($Ad->all() as $row): ?>
                <tr>
                    <td><input type="text" name="text[]" value="<?= htmlspecialchars($row['text']) ?>" style="width:95%;"></td>
                    <td><input type="checkbox" name="sh[]" value="<?= $row['id'] ?>" <?= $row['sh'] == 1 ? 'checked' : '' ?>></td>
                    <td><input type="checkbox" name="del[]" value="<?= $row['id'] ?>"></td>
                    <input type="hidden" name="id[]" value="<?= $row['id'] ?>">
                </tr>
            <?php endforeach; ?>
        </table>
        <table width="100%" style="margin-top:20px;">
            <tr>
                <td width="200px"><input type="button" onclick="op('#cover','#cvr','./modal/ad.php')" value="新增動態文字廣告"></td>
                <td class="cent">
                    <input type="hidden" name="table" value="ad">
                    <input type="submit" value="修改確定" class="btn">
                    <input type="reset" value="重置" class="btn">
                </td>
            </tr>
        </table>
    </form>
</div>
