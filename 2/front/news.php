<fieldset>
    <legend>目前位置：首頁 &gt; 最新文章區</legend>
    <table class="list-table">
        <tr>
            <th width="30%">標題</th>
            <th width="50%">內容</th>
            <th width="20%"></th>
        </tr>
        <?php
        $total = $News->count(['sh' => 1]);
        $div = 5;
        $pages = max(1, ceil($total / $div));
        $now = max(1, min($pages, (int)($_GET['p'] ?? 1)));
        $start = ($now - 1) * $div;
        foreach ($News->all(['sh' => 1], " LIMIT $start, $div") as $row):
        ?>
            <tr>
                <td class="clo" style="cursor:pointer;" onclick="toggleRow(this)"><?= htmlspecialchars($row['title']) ?></td>
                <td>
                    <span class="short"><?= htmlspecialchars(mb_substr($row['text'], 0, 20)) ?>...</span>
                    <span class="full" style="display:none;"><?= nl2br(htmlspecialchars($row['text'])) ?></span>
                </td>
                <td class="ct">
                    <?php if (isset($_SESSION['user'])): ?>
                        <?php $chk = $Log->count(['news' => $row['id'], 'user' => $_SESSION['user']]); ?>
                        <span class="good" onclick="good(<?= $row['id'] ?>)"><?= $chk > 0 ? '收回讚' : '讚' ?></span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <div class="ct" style="margin-top:10px;">
        <?php if ($now > 1): ?><a href="?do=news&p=<?= $now - 1 ?>">&lt;</a><?php endif; ?>
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <a href="?do=news&p=<?= $i ?>" style="margin:0 4px; font-size:<?= $i == $now ? '20px' : '14px' ?>;"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($now < $pages): ?><a href="?do=news&p=<?= $now + 1 ?>">&gt;</a><?php endif; ?>
    </div>
</fieldset>
<script>
function toggleRow(td) {
    const nextTd = td.nextElementSibling;
    const s = nextTd.querySelector('.short');
    const f = nextTd.querySelector('.full');
    const showFull = s.style.display !== 'none';
    s.style.display = showFull ? 'none' : 'inline';
    f.style.display = showFull ? 'inline' : 'none';
}
</script>
