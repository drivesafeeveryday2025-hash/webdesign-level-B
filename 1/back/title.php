<div>
    <p class="t cent">網站標題管理</p>
    <form method="post" action="./api/edit.php">
        <table class="back-table">
            <tr class="yel">
                <td width="45%">網站標題</td>
                <td width="23%">替代文字</td>
                <td width="7%">顯示</td>
                <td width="7%">刪除</td>
                <td></td>
            </tr>
            <?php foreach ($Title->all() as $row): ?>
                <tr>
                    <td><img src="./img/<?= htmlspecialchars($row['img']) ?>" style="width:300px; height:30px; object-fit:cover;"></td>
                    <td><input type="text" name="text[]" value="<?= htmlspecialchars($row['text']) ?>"></td>
                    <td><input type="radio" name="sh" value="<?= $row['id'] ?>" <?= $row['sh'] == 1 ? 'checked' : '' ?>></td>
                    <td><input type="checkbox" name="del[]" value="<?= $row['id'] ?>"></td>
                    <td><input type="button" value="更新圖片" onclick="op('#cover','#cvr','./modal/upload.php?table=title&id=<?= $row['id'] ?>')"></td>
                    <input type="hidden" name="id[]" value="<?= $row['id'] ?>">
                </tr>
            <?php endforeach; ?>
        </table>
        <table width="100%" style="margin-top:20px;">
            <tr>
                <td width="200px"><input type="button" onclick="op('#cover','#cvr','./modal/title.php')" value="新增網站標題圖片"></td>
                <td class="cent">
                    <input type="hidden" name="table" value="title">
                    <input type="submit" value="修改確定" class="btn">
                    <input type="reset" value="重置" class="btn">
                </td>
            </tr>
        </table>
    </form>
</div>
