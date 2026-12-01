<?php include_once "base.php"; ?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>卓越科技大學校園資訊系統</title>
    <link href="./css/css.css" rel="stylesheet" type="text/css">
    <script src="./js/js.js"></script>
</head>
<body>
<div id="cover">
    <div id="coverr">
        <a style="position:absolute; right:8px; top:6px; cursor:pointer; z-index:9999; font-weight:bold;" onclick="cl('#cover')">X</a>
        <div id="cvr" style="width:100%;"></div>
    </div>
</div>

<div id="main">
    <?php $title = $Title->find(['sh' => 1]); ?>
    <a title="<?= htmlspecialchars($title['text'] ?? '') ?>" href="index.php">
        <div class="ti" style="background-image:url('./img/<?= htmlspecialchars($title['img'] ?? '01B01.jpg') ?>');"></div>
    </a>

    <div id="ms">
        <div id="lf">
            <div id="menuput" class="dbor">
                <span class="t">主選單區</span>
                <?php
                $mains = $Menu->all(['sh' => 1, 'main_id' => 0]);
                foreach ($mains as $main):
                ?>
                    <div class="mainmu">
                        <a href="<?= htmlspecialchars($main['href']) ?>"><?= htmlspecialchars($main['text']) ?></a>
                        <div class="mw">
                            <?php
                            $subs = $Menu->all(['main_id' => $main['id']]);
                            foreach ($subs as $sub):
                            ?>
                                <div class="mainmu2">
                                    <a href="<?= htmlspecialchars($sub['href']) ?>"><?= htmlspecialchars($sub['text']) ?></a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="dbor" style="margin:4px; width:96%; height:110px; line-height:100px;">
                <span class="t">進站總人數 : <?= $Total->find(1)['total'] ?? 0 ?></span>
            </div>
        </div>

        <?php
        $do = $_GET['do'] ?? 'main';
        $file = "./front/{$do}.php";
        if (file_exists($file)) {
            include $file;
        } else {
            include "./front/main.php";
        }
        ?>

        <div id="alt" class="di" style="display:none;"></div>

        <div class="ri">
            <?php if (isset($_SESSION['login'])): ?>
                <button style="width:100%; height:48px; margin-bottom:6px;" onclick="lo('back.php')">返回管理</button>
            <?php else: ?>
                <button style="width:100%; height:48px; margin-bottom:6px;" onclick="lo('?do=login')">管理登入</button>
            <?php endif; ?>

            <div style="width:94%; border:1px solid #EE7700; padding:6px;">
                <span class="t">校園映象區</span>
                <div class="cent" onclick="pp(1)" style="cursor:pointer; margin:4px 0;">
                    <img src="./icon/01E01.jpg" alt="上一張">
                </div>
                <?php
                $imgs = $Image->all(['sh' => 1]);
                foreach ($imgs as $idx => $img):
                ?>
                    <div class="im" id="ssaa<?= $idx ?>">
                        <img src="./img/<?= htmlspecialchars($img['img']) ?>" alt="校園映象">
                    </div>
                <?php endforeach; ?>
                <div class="cent" onclick="pp(2)" style="cursor:pointer; margin:4px 0;">
                    <img src="./icon/01E02.jpg" alt="下一張">
                </div>
                <script>
                    var nowpage = 0, num = <?= count($imgs) ?>;
                    function pp(x) {
                        if (x == 1 && nowpage > 0) nowpage--;
                        if (x == 2 && (nowpage + 3) < num) nowpage++;
                        document.querySelectorAll('.im').forEach(el => el.style.display = 'none');
                        for (let s = 0; s < 3; s++) {
                            const target = document.getElementById('ssaa' + (s + nowpage));
                            if (target) target.style.display = 'block';
                        }
                    }
                    pp(0);
                </script>
            </div>
        </div>
    </div>

    <div id="bo">
        <span class="t" style="border:none;"><?= htmlspecialchars($Bottom->find(1)['bottom'] ?? '') ?></span>
    </div>
</div>
</body>
</html>
