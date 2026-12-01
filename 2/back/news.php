<fieldset>
    <legend>最新文章管理</legend>
    <form action="./api/edit_news.php" method="post">
        <table class="list-table">
            <tr>
                <th width="10%">編號</th>
                <th width="65%">標題</th>
                <th width="12%">顯示</th>
                <th width="13%">刪除</th>
            </tr>
            <?php
            $total = $News->count();
            $div = 3;
            $pages = max(1, ceil($total / $div));
            $now = max(1, min($pages, (int)($_GET['p'] ?? 1)));
            $start = ($now - 1) * $div;
            foreach ($News->all(" LIMIT $start, $div") as $idx => $row):
            ?>
                <tr>
                    <td class="ct clo"><?= $start + $idx + 1 ?>.</td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td class="ct"><input type="checkbox" name="sh[]" value="<?= $row['id'] ?>" <?= $row['sh'] == 1 ? 'checked' : '' ?>></td>
                    <td class="ct"><input type="checkbox" name="del[]" value="<?= $row['id'] ?>"></td>
                    <input type="hidden" name="id[]" value="<?= $row['id'] ?>">
                </tr>
            <?php endforeach; ?>
        </table>
        <div class="ct" style="margin:10px 0;">
            <?php if ($now > 1): ?><a href="?do=news&p=<?= $now - 1 ?>">&lt;</a><?php endif; ?>
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <a href="?do=news&p=<?= $i ?>" style="margin:0 4px; font-size:<?= $i == $now ? '20px' : '14px' ?>;"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($now < $pages): ?><a href="?do=news&p=<?= $now + 1 ?>">&gt;</a><?php endif; ?>
        </div>
        <div class="ct">
            <input type="submit" value="確定修改">
        </div>
    </form>
</fieldset>
