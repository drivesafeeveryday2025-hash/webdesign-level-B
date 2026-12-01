<?php
include_once "base.php";
if (!isset($_SESSION['login'])) {
    to("index.php?do=login");
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>卓越科技大學校園資訊系統 - 後台管理</title>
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
                <span class="t">後台管理選單</span>
                <div class="mainmu"><a href="?do=title">網站標題管理</a></div>
                <div class="mainmu"><a href="?do=ad">動態文字廣告管理</a></div>
                <div class="mainmu"><a href="?do=mvim">動畫圖片管理</a></div>
                <div class="mainmu"><a href="?do=image">校園映象資料管理</a></div>
                <div class="mainmu"><a href="?do=total">進站總人數管理</a></div>
                <div class="mainmu"><a href="?do=bottom">頁尾版權資料管理</a></div>
                <div class="mainmu"><a href="?do=news">最新消息資料管理</a></div>
                <div class="mainmu"><a href="?do=admin">管理者帳號管理</a></div>
                <div class="mainmu"><a href="?do=menu">選單管理</a></div>
            </div>
            <div class="dbor" style="margin:4px; width:96%; height:70px; line-height:60px;">
                <span class="t">進站總人數 : <?= $Total->find(1)['total'] ?? 0 ?></span>
            </div>
        </div>

        <div class="di" style="border-left:none;">
            <table width="100%">
                <tr>
                    <td style="width:70%; font-weight:bold;">後台管理區</td>
                    <td style="text-align:right;">
                        <button onclick="lo('./api/logout.php')" style="width:90px; height:32px;">管理登出</button>
                    </td>
                </tr>
            </table>
            <hr>
            <?php
            $do = $_GET['do'] ?? 'title';
            $file = "./back/{$do}.php";
            if (file_exists($file)) {
                include $file;
            } else {
                include "./back/title.php";
            }
            ?>
        </div>
    </div>

    <div id="bo">
        <span class="t" style="border:none;"><?= htmlspecialchars($Bottom->find(1)['bottom'] ?? '') ?></span>
    </div>
</div>
</body>
</html>
