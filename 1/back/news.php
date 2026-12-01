<div>
    <p class="t cent">最新消息資料管理</p>
    <form method="post" action="./api/edit.php">
        <table class="back-table">
            <tr class="yel">
                <td width="68%">最新消息資料內容</td>
                <td width="10%">顯示</td>
                <td width="10%">刪除</td>
            </tr>
            <?php
            $total = $News->count();
            $div = 5;
            $pages = max(1, ceil($total / $div));
            $now = max(1, min($pages, (int)($_GET['p'] ?? 1)));
            $start = ($now - 1) * $div;
            foreach ($News->all(" LIMIT $start, $div") as $row):
            ?>
                <tr>
                    <td><textarea name="text[]" style="width:95%; height:55px;"><?= htmlspecialchars($row['text']) ?></textarea></td>
                    <td><input type="checkbox" name="sh[]" value="<?= $row['id'] ?>" <?= $row['sh'] == 1 ? 'checked' : '' ?>></td>
                    <td><input type="checkbox" name="del[]" value="<?= $row['id'] ?>"></td>
                    <input type="hidden" name="id[]" value="<?= $row['id'] ?>">
                </tr>
            <?php endforeach; ?>
        </table>
        <div class="cent" style="margin:10px 0;">
            <?php if ($now > 1): ?><a class="bl" href="?do=news&p=<?= $now - 1 ?>">&lt;</a><?php endif; ?>
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <a class="bl" href="?do=news&p=<?= $i ?>" style="font-size:<?= $i == $now ? '20px' : '15px' ?>;"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($now < $pages): ?><a class="bl" href="?do=news&p=<?= $now + 1 ?>">&gt;</a><?php endif; ?>
        </div>
        <table width="100%" style="margin-top:10px;">
            <tr>
                <td width="200px"><input type="button" onclick="op('#cover','#cvr','./modal/news.php')" value="新增最新消息資料"></td>
                <td class="cent">
                    <input type="hidden" name="table" value="news">
                    <input type="submit" value="修改確定" class="btn">
                    <input type="reset" value="重置" class="btn">
                </td>
            </tr>
        </table>
    </form>
</div>
