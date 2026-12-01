<div class="di">
    <marquee scrolldelay="120" direction="left" style="width:100%; height:36px; line-height:36px;">
        <?php
        $ads = $Ad->all(['sh' => 1]);
        foreach ($ads as $ad) {
            echo htmlspecialchars($ad['text']) . "&nbsp;&nbsp;&nbsp;&nbsp;";
        }
        ?>
    </marquee>
    <h3>更多最新消息顯示區</h3>
    <hr>
    <?php
    $total = $News->count(['sh' => 1]);
    $div = 5;
    $pages = max(1, ceil($total / $div));
    $now = max(1, min($pages, (int)($_GET['p'] ?? 1)));
    $start = ($now - 1) * $div;
    $rows = $News->all(['sh' => 1], " LIMIT $start, $div");
    ?>
    <ol start="<?= $start + 1 ?>" style="position:relative;">
        <?php foreach ($rows as $row): ?>
            <li class="sswww" style="margin:6px 0; border-bottom:1px dashed #ddd;">
                <?= htmlspecialchars(mb_substr($row['text'], 0, 26)) ?>...
                <span class="all" style="display:none;"><?= nl2br(htmlspecialchars($row['text'])) ?></span>
            </li>
        <?php endforeach; ?>
    </ol>
    <div id="altt"></div>

    <div class="cent" style="margin-top:12px;">
        <?php if ($now > 1): ?>
            <a class="bl" href="?do=news&p=<?= $now - 1 ?>">&lt;</a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <a class="bl" href="?do=news&p=<?= $i ?>" style="font-size:<?= $i == $now ? '20px' : '15px' ?>; font-weight:<?= $i == $now ? 'bold' : 'normal' ?>;"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($now < $pages): ?>
            <a class="bl" href="?do=news&p=<?= $now + 1 ?>">&gt;</a>
        <?php endif; ?>
    </div>

    <script>
        document.querySelectorAll('.sswww').forEach(el => {
            el.addEventListener('mouseenter', function () {
                const altt = document.getElementById('altt');
                altt.innerHTML = this.querySelector('.all').innerHTML;
                altt.style.top = (this.offsetTop + 70) + "px";
                altt.style.left = "140px";
                altt.style.display = "block";
            });
            el.addEventListener('mouseleave', function () {
                document.getElementById('altt').style.display = 'none';
            });
        });
    </script>
</div>
