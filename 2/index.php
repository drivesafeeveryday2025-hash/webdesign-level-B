<?php include_once "base.php"; ?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>健康促進網</title>
    <link href="./css/css.css" rel="stylesheet" type="text/css">
    <script src="./js/js.js"></script>
</head>
<body>
<div id="alerr"></div>
<div id="all">
    <div id="title">
        <span>
            <?= date("m 月 d 日 l") ?> |
            今日瀏覽: <?= $Total->find(['date' => date("Y-m-d")])['total'] ?? 0 ?> |
            累計瀏覽: <?= $Total->sum('total') ?>
        </span>
        <a href="index.php" style="text-decoration:none; color:#2b662b; font-weight:bold;">回首頁</a>
    </div>
    <div id="title2">
        <a href="index.php" title="健康促進網-回首頁">
            <img src="./img/02B01.jpg" alt="健康促進網-回首頁">
        </a>
    </div>

    <div id="mm">
        <div class="hal" id="lef">
            <a class="blo" href="?do=po">分類網誌</a>
            <a class="blo" href="?do=news">最新文章</a>
            <a class="blo" href="?do=pop">人氣文章</a>
            <a class="blo" href="?do=know">講座訊息</a>
            <a class="blo" href="?do=que">問卷調查</a>
        </div>

        <div class="hal s" id="main">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; border-bottom:1px solid #eee; padding-bottom:6px;">
                <marquee style="width:76%;">請民眾踴躍投稿電子報，讓電子報成為大家相互交流、分享的園地！詳見最新文章</marquee>
                <span style="white-space:nowrap;">
                    <?php if (isset($_SESSION['user'])): ?>
                        歡迎，<?= htmlspecialchars($_SESSION['user']) ?>
                        <?php if ($_SESSION['user'] === 'admin'): ?>
                            <button onclick="lo('back.php')">管理</button>
                        <?php endif; ?>
                        <button onclick="lo('./api/logout.php')">登出</button>
                    <?php else: ?>
                        <a href="?do=login">會員登入</a>
                    <?php endif; ?>
                </span>
            </div>

            <div>
                <?php
                $do = $_GET['do'] ?? 'main';
                $file = "./front/{$do}.php";
                if (file_exists($file)) {
                    include $file;
                } else {
                    include "./front/main.php";
                }
                ?>
            </div>
        </div>
    </div>

    <div id="bottom">
        <div>
            本網站建議使用：IE9.0以上版本，1024 x 768 pixels 以上觀賞瀏覽 ， Copyright &copy; <?= date("Y") ?>健康促進網社群平台 All Right Reserved<br>
            服務信箱：health@test.labor.gov.tw
        </div>
        <img src="./img/02B02.jpg" alt="健康促進網" style="height:60px;">
    </div>
</div>
</body>
</html>
