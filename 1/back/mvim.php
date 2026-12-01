<div>
    <p class="t cent">動畫圖片管理</p>
    <form method="post" action="./api/edit.php">
        <table class="back-table">
            <tr class="yel">
                <td width="68%">動畫圖片</td>
                <td width="10%">顯示</td>
                <td width="10%">刪除</td>
                <td></td>
            </tr>
            <?php foreach ($Mvim->all() as $row): ?>
                <tr>
                    <td><img src="./img/<?= htmlspecialchars($row['img']) ?>" style="width:120px; height:80px; object-fit:contain;"></td>
                    <td><input type="checkbox" name="sh[]" value="<?= $row['id'] ?>" <?= $row['sh'] == 1 ? 'checked' : '' ?>></td>
                    <td><input type="checkbox" name="del[]" value="<?= $row['id'] ?>"></td>
                    <td><input type="button" value="更換動畫" onclick="op('#cover','#cvr','./modal/upload.php?table=mvim&id=<?= $row['id'] ?>')"></td>
                    <input type="hidden" name="id[]" value="<?= $row['id'] ?>">
                </tr>
            <?php endforeach; ?>
        </table>
        <table width="100%" style="margin-top:20px;">
            <tr>
                <td width="200px"><input type="button" onclick="op('#cover','#cvr','./modal/mvim.php')" value="新增動畫圖片"></td>
                <td class="cent">
                    <input type="hidden" name="table" value="mvim">
                    <input type="submit" value="修改確定" class="btn">
                    <input type="reset" value="重置" class="btn">
                </td>
            </tr>
        </table>
    </form>
</div>
