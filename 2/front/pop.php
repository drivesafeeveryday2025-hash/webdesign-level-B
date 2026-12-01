<fieldset>
    <legend>目前位置：首頁 &gt; 人氣文章區</legend>
    <table class="list-table">
        <tr>
            <th width="30%">標題</th>
            <th width="50%">內容</th>
            <th width="20%">人氣</th>
        </tr>
        <?php
        $total = $News->count(['sh' => 1]);
        $div = 5;
        $pages = max(1, ceil($total / $div));
        $now = max(1, min($pages, (int)($_GET['p'] ?? 1)));
        $start = ($now - 1) * $div;
        foreach ($News->all(['sh' => 1], " ORDER BY `good` DESC LIMIT $start, $div") as $row):
        ?>
            <tr>
                <td class="clo pop-title" style="cursor:pointer;">
                    <?= htmlspecialchars($row['title']) ?>
                    <div class="pop-full" style="display:none;">
                        <h3 style="color:#66ccff; margin-top:0;"><?= htmlspecialchars($row['title']) ?></h3>
                        <div><?= nl2br(htmlspecialchars($row['text'])) ?></div>
                    </div>
                </td>
                <td class="pop-title" style="cursor:pointer;">
                    <?= htmlspecialchars(mb_substr($row['text'], 0, 20)) ?>...
                    <div class="pop-full" style="display:none;">
                        <h3 style="color:#66ccff; margin-top:0;"><?= htmlspecialchars($row['title']) ?></h3>
                        <div><?= nl2br(htmlspecialchars($row['text'])) ?></div>
                    </div>
                </td>
                <td class="ct">
                    <?= $row['good'] ?>個人說<img src="./icon/02B03.jpg" style="width:18px; vertical-align:middle;" alt="讚">
                    <?php if (isset($_SESSION['user'])): ?>
                        <?php $chk = $Log->count(['news' => $row['id'], 'user' => $_SESSION['user']]); ?>
                        - <span class="good" onclick="good(<?= $row['id'] ?>)"><?= $chk > 0 ? '收回讚' : '讚' ?></span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <div class="ct" style="margin-top:10px;">
        <?php if ($now > 1): ?><a href="?do=pop&p=<?= $now - 1 ?>">&lt;</a><?php endif; ?>
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <a href="?do=pop&p=<?= $i ?>" style="margin:0 4px; font-size:<?= $i == $now ? '20px' : '14px' ?>;"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($now < $pages): ?><a href="?do=pop&p=<?= $now + 1 ?>">&gt;</a><?php endif; ?>
    </div>
</fieldset>
<script>
document.querySelectorAll('.pop-title').forEach(el => {
    el.addEventListener('mouseenter', function (e) {
        const box = document.getElementById('alerr');
        box.innerHTML = this.querySelector('.pop-full').innerHTML;
        box.style.left = (e.clientX + 15) + 'px';
        box.style.top = (e.clientY + 15) + 'px';
        box.style.display = 'block';
    });
    el.addEventListener('mouseleave', function () {
        document.getElementById('alerr').style.display = 'none';
    });
});
</script>
