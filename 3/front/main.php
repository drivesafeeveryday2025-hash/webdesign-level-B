<div class="half">
    <div class="rb">
        <div class="tab">預告片介紹</div>
        <div id="poster">
            <div class="lists">
                <?php
                $posters = $Poster->all(['sh' => 1], " ORDER BY `rank`");
                foreach ($posters as $idx => $p):
                ?>
                    <div class="pos" data-ani="<?= $p['ani'] ?>" style="<?= $idx === 0 ? 'display:block;' : 'display:none;' ?>">
                        <img src="./img/<?= htmlspecialchars($p['img']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                        <div style="margin-top:4px;"><?= htmlspecialchars($p['name']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="controls">
                <div class="left" onclick="moveBtns(-1)">&lt;</div>
                <div class="btns" id="btnBar">
                    <?php foreach ($posters as $idx => $p): ?>
                        <div class="btn-item" onclick="showPos(<?= $idx ?>)">
                            <img src="./img/<?= htmlspecialchars($p['img']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                            <div><?= htmlspecialchars(mb_substr($p['name'], 0, 5)) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="right" onclick="moveBtns(1)">&gt;</div>
            </div>
        </div>
    </div>
</div>

<div class="half">
    <div class="rb">
        <div class="tab">院線片清單</div>
        <?php
        $today = date("Y-m-d");
        $ondate = date("Y-m-d", strtotime("-2 days"));
        $total = $Movie->count(" WHERE `sh`='1' && `ondate` BETWEEN '$ondate' AND '$today'");
        $div = 4;
        $pages = max(1, ceil($total / $div));
        $now = max(1, min($pages, (int)($_GET['p'] ?? 1)));
        $start = ($now - 1) * $div;
        $movies = $Movie->all(" WHERE `sh`='1' && `ondate` BETWEEN '$ondate' AND '$today'", " ORDER BY `rank` LIMIT $start, $div");
        ?>
        <div class="movie-grid">
            <?php foreach ($movies as $m): ?>
                <div class="movie-box">
                    <a href="?do=intro&id=<?= $m['id'] ?>">
                        <img class="poster-thumb" src="./img/<?= htmlspecialchars($m['poster']) ?>" alt="<?= htmlspecialchars($m['name']) ?>">
                    </a>
                    <div style="font-size:12px; flex:1;">
                        <div style="font-weight:bold; font-size:14px; margin-bottom:4px;"><?= htmlspecialchars($m['name']) ?></div>
                        <div>分級：<img src="./icon/03C0<?= $m['level'] ?>.png" style="height:18px; vertical-align:middle;"> <?= $levelNames[$m['level']] ?? '' ?></div>
                        <div>上映日期：<?= htmlspecialchars($m['ondate']) ?></div>
                        <div style="margin-top:8px;">
                            <button onclick="lo('?do=intro&id=<?= $m['id'] ?>')">劇情簡介</button>
                            <button onclick="lo('?do=order&id=<?= $m['id'] ?>')">線上訂票</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="ct" style="padding:8px;">
            <?php if ($now > 1): ?><a href="?p=<?= $now - 1 ?>" style="color:#ffd666;">&lt;</a><?php endif; ?>
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <a href="?p=<?= $i ?>" style="color:#ffd666; margin:0 4px; font-size:<?= $i == $now ? '20px' : '14px' ?>;"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($now < $pages): ?><a href="?p=<?= $now + 1 ?>" style="color:#ffd666;">&gt;</a><?php endif; ?>
        </div>
    </div>
</div>

<script>
const posEls = Array.from(document.querySelectorAll('.pos'));
let curPos = 0;
let btnOffset = 0;
let timer = null;

function showPos(idx) {
    if (posEls.length === 0) return;
    const prev = posEls[curPos];
    const next = posEls[idx];
    if (prev === next) return;
    const ani = parseInt(next.dataset.ani || '1', 10);

    prev.style.display = 'none';
    next.style.display = 'block';
    next.style.opacity = '0';
    next.style.transform = ani === 2 ? 'scale(0.5)' : (ani === 3 ? 'translateX(100%)' : 'none');

    requestAnimationFrame(() => {
        next.style.opacity = '1';
        next.style.transform = 'none';
    });
    curPos = idx;
}

function startPosterTimer() {
    if (posEls.length > 1) {
        timer = setInterval(() => {
            showPos((curPos + 1) % posEls.length);
        }, 2500);
    }
}
startPosterTimer();

function moveBtns(dir) {
    const items = document.querySelectorAll('.btn-item');
    if (items.length <= 4) return;
    btnOffset = Math.max(0, Math.min(items.length - 4, btnOffset + dir));
    items.forEach((el, i) => {
        el.style.display = (i >= btnOffset && i < btnOffset + 4) ? 'block' : 'none';
    });
}
moveBtns(0);
</script>
