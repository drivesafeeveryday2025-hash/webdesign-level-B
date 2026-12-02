<?php
include_once "base.php";
if (!isset($_SESSION['admin'])) {
    to("index.php?do=admin");
}
$userRow = $Admin->find(['acc' => $_SESSION['admin']]);
$pr = @unserialize($userRow['pr'] ?? '') ?: [];
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>精品電子商務網站 - 後台管理</title>
    <link href="./css/css.css" rel="stylesheet" type="text/css">
    <script src="./js/js.js"></script>
</head>
<body>
<div id="main">
    <div id="top">
        <a href="index.php"><img src="./icon/0416.jpg" alt="精品電子商務網站" style="height:75px;"><img src="./icon/0417.jpg" alt="後台管理中心" style="height:55px; margin-left:8px;"></a>
        <div class="nav-links">
            <span>管理員：<?= htmlspecialchars($_SESSION['admin']) ?></span> |
            <a href="index.php">回前台</a>
        </div>
    </div>

    <div id="body">
        <div id="left">
            <div>
                <div class="ww"><a href="?do=admin">管理權限設置</a></div>
                <?php if (in_array(1, $pr)): ?><div class="ww"><a href="?do=th">商品分類與管理</a></div><?php endif; ?>
                <?php if (in_array(2, $pr)): ?><div class="ww"><a href="?do=order">訂單管理</a></div><?php endif; ?>
                <?php if (in_array(3, $pr)): ?><div class="ww"><a href="?do=mem">會員管理</a></div><?php endif; ?>
                <?php if (in_array(4, $pr)): ?><div class="ww"><a href="?do=bot">頁尾版權管理</a></div><?php endif; ?>
                <?php if (in_array(5, $pr)): ?><div class="ww"><a href="?do=news">最新消息管理</a></div><?php endif; ?>
                <div class="ww"><a href="./api/logout.php" style="color:#c1121f;">登出</a></div>
            </div>
        </div>

        <div id="right">
            <?php
            $do = $_GET['do'] ?? 'admin';
            $file = "./back/{$do}.php";
            if (file_exists($file)) {
                include $file;
            } else {
                include "./back/admin.php";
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
