<?php
include_once "base.php";
if (isset($_POST['acc']) && isset($_POST['pw'])) {
    if ($_POST['acc'] === 'admin' && $_POST['pw'] === '1234') {
        $_SESSION['login'] = 1;
    } else {
        $error = "帳號或密碼錯誤";
    }
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>ABC影城 - 後台管理</title>
    <link href="./css/css.css" rel="stylesheet" type="text/css">
    <script src="./js/js.js"></script>
</head>
<body>
<div id="main">
    <div id="top">
        <a href="index.php" class="brand">ABC影城 - 管理系統</a>
        <div>
            <?php if (isset($_SESSION['login'])): ?>
                <button onclick="lo('index.php')">回前台</button>
            <?php endif; ?>
        </div>
    </div>
    <div id="top2">
        <a href="index.php">首頁</a>
        <a href="index.php?do=order">線上訂票</a>
        <a href="back.php">管理系統</a>
    </div>
    <div id="mm">
        <?php if (isset($_SESSION['login'])): ?>
            <div class="ct" style="margin-bottom:12px;">
                <a href="?do=main" style="color:#ffd666; margin:0 10px;">管理首頁</a>
                <a href="?do=order" style="color:#ffd666; margin:0 10px;">訂票管理</a>
                <a href="?do=poster" style="color:#ffd666; margin:0 10px;">預告片海報管理</a>
                <a href="?do=movie" style="color:#ffd666; margin:0 10px;">院線片管理</a>
            </div>
            <?php
            $do = $_GET['do'] ?? 'main';
            $file = "./back/{$do}.php";
            if (file_exists($file)) {
                include $file;
            } else {
                include "./back/main.php";
            }
            ?>
        <?php else: ?>
            <form action="back.php" method="post" style="width:320px; margin:60px auto; background:#3a3a3a; padding:20px; border:1px solid #666;">
                <h3 class="ct">管理員登入</h3>
                <?php if (!empty($error)): ?><p class="ct" style="color:#ff7875;"><?= $error ?></p><?php endif; ?>
                <p>帳號：<input type="text" name="acc" required></p>
                <p>密碼：<input type="password" name="pw" required></p>
                <p class="ct"><input type="submit" value="登入"></p>
            </form>
        <?php endif; ?>
    </div>
    <div id="bo" class="ct">
        &copy; Copyright <?= date("Y") ?> ABC影城 All Rights Reserved.
    </div>
</div>
</body>
</html>
