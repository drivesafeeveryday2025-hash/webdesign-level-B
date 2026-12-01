<?php include_once "base.php"; ?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>ABC影城</title>
    <link href="./css/css.css" rel="stylesheet" type="text/css">
    <script src="./js/js.js"></script>
</head>
<body>
<div id="main">
    <div id="top">
        <a href="index.php" class="brand">ABC影城</a>
        <div style="color:#ccc;">線上訂票與院線資訊系統</div>
    </div>
    <div id="top2">
        <a href="index.php">首頁</a>
        <a href="?do=order">線上訂票</a>
        <a href="index.php">會員系統</a>
        <a href="back.php">管理系統</a>
    </div>
    <div id="mm">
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
    <div id="bo" class="ct">
        &copy; Copyright <?= date("Y") ?> ABC影城 All Rights Reserved.
    </div>
</div>
</body>
</html>
