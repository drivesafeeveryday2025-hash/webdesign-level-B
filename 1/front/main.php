<div class="di">
    <marquee scrolldelay="120" direction="left" style="width:100%; height:36px; line-height:36px;">
        <?php
        $ads = $Ad->all(['sh' => 1]);
        foreach ($ads as $ad) {
            echo htmlspecialchars($ad['text']) . "&nbsp;&nbsp;&nbsp;&nbsp;";
        }
        ?>
    </marquee>
    <div style="height:28px; width:100%;"></div>

    <div id="mwww">
        <span style="color:#888;">沒有資料</span>
    </div>
    <script>
        var lin = [
            <?php
            $mvims = $Mvim->all(['sh' => 1]);
            foreach ($mvims as $mv) {
                echo "'./img/" . htmlspecialchars($mv['img'], ENT_QUOTES) . "',";
            }
            ?>
        ];
        var now = 0;
        function ww() {
            if (lin.length === 0) return;
            document.getElementById("mwww").innerHTML = "<img src='" + lin[now] + "' alt='動畫圖片'>";
            now = (now + 1) % lin.length;
        }
        if (lin.length > 0) {
            ww();
            if (lin.length > 1) setInterval(ww, 3000);
        }
    </script>

    <div style="width:98%; margin:8px auto; border:1px solid #EE7700; padding:8px; position:relative;">
        <span class="t" style="text-align:left;">
            最新消息區
            <?php if ($News->count(['sh' => 1]) > 5): ?>
                <a href="?do=news" style="float:right; font-size:13px;">More...</a>
            <?php endif; ?>
        </span>
        <ul class="ssaa">
            <?php
            $newsList = $News->all(['sh' => 1], " LIMIT 5");
            foreach ($newsList as $n):
            ?>
                <li>
                    <?= htmlspecialchars(mb_substr($n['text'], 0, 22)) ?>...
                    <span class="all" style="display:none;"><?= nl2br(htmlspecialchars($n['text'])) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
        <div id="altt"></div>
    </div>

    <script>
        document.querySelectorAll('.ssaa li').forEach(li => {
            li.addEventListener('mouseenter', function () {
                const all = this.querySelector('.all').innerHTML;
                const altt = document.getElementById('altt');
                altt.innerHTML = "<div style='white-space:pre-wrap;'>" + all + "</div>";
                altt.style.top = (this.offsetTop + 30) + "px";
                altt.style.left = "120px";
                altt.style.display = "block";
            });
            li.addEventListener('mouseleave', function () {
                document.getElementById('altt').style.display = 'none';
            });
        });
    </script>
</div>
