<?php include_once "base.php"; ?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>精品電子商務網站</title>
    <link href="./css/css.css" rel="stylesheet" type="text/css">
    <script src="./js/js.js"></script>
</head>
<body>
<div id="main">
    <div id="top">
        <a href="index.php" style="text-decoration:none; font-size:26px; font-weight:bold; color:#5c3d2e;">精品電子商務網站</a>
        <div class="nav-links">
            <a href="index.php">回首頁</a> |
            <a href="?do=news">最新消息</a> |
            <a href="?do=look">購物流程</a> |
            <a href="?do=buycart">購物車</a> |
            <?php if (isset($_SESSION['mem'])): ?>
                <a href="./api/logout.php">登出 (<?= htmlspecialchars($_SESSION['mem']) ?>)</a> |
            <?php else: ?>
                <a href="?do=login">會員登入</a> |
            <?php endif; ?>
            <?php if (isset($_SESSION['admin'])): ?>
                <a href="back.php">返回管理</a>
            <?php else: ?>
                <a href="?do=admin">管理登入</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="marquee-bar">
        <marquee>情人節特惠活動 &nbsp;&nbsp;&nbsp;&nbsp; 年終特賣會開跑了</marquee>
    </div>

    <div id="body">
        <div id="left">
            <div>
                <div class="ww">
                    <a href="?type=0">全部商品(<?= $Goods->count(['sh' => 1]) ?>)</a>
                </div>
                <?php
                $bigs = $Type->all(['big_id' => 0]);
                foreach ($bigs as $b):
                ?>
                    <div class="ww">
                        <a href="?type=<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?>(<?= $Goods->count(['sh' => 1, 'big' => $b['id']]) ?>)</a>
                        <div class="s">
                            <?php foreach ($Type->all(['big_id' => $b['id']]) as $m): ?>
                                <a href="?type=<?= $m['id'] ?>"><?= htmlspecialchars($m['name']) ?>(<?= $Goods->count(['sh' => 1, 'mid' => $m['id']]) ?>)</a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div style="text-align:center; padding-top:12px; border-top:1px solid #eee;">
                <div style="font-size:12px; color:#666;">進站總人數</div>
                <div style="color:#c1121f; font-size:20px; font-weight:bold;">00005</div>
            </div>
        </div>

        <div id="right">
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

    <div id="bottom" class="ct">
        <?= htmlspecialchars($Bot->find(1)['bottom'] ?? '') ?>
    </div>
</div>
</body>
</html>
