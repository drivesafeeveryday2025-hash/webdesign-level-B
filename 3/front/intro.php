<?php
$id = (int)($_GET['id'] ?? 0);
$movie = $Movie->find($id);
if (!$movie) {
    echo "<p class='ct'>查無電影資料</p>";
    return;
}
?>
<div class="rb" style="padding:16px; display:flex; gap:18px;">
    <div style="width:45%; text-align:center;">
        <img src="./img/<?= htmlspecialchars($movie['poster']) ?>" style="max-width:260px; max-height:360px; border:2px solid #ffd666;">
        <?php if (!empty($movie['trailer']) && file_exists("./img/" . $movie['trailer'])): ?>
            <video src="./img/<?= htmlspecialchars($movie['trailer']) ?>" controls style="width:100%; max-width:260px; margin-top:10px; border:1px solid #ffd666;"></video>
        <?php else: ?>
            <div style="margin-top:8px; color:#ccc;">預告片檔名：<?= htmlspecialchars($movie['trailer']) ?></div>
        <?php endif; ?>
    </div>
    <div style="flex:1;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h2 style="margin:0; color:#ffd666;">片名：<?= htmlspecialchars($movie['name']) ?></h2>
            <button onclick="lo('?do=order&id=<?= $movie['id'] ?>')">立即訂票</button>
        </div>
        <hr>
        <p>劇情介紹：<?= nl2br(htmlspecialchars($movie['intro'])) ?></p>
        <p>分級：<img src="./icon/03C0<?= $movie['level'] ?>.png" style="height:22px; vertical-align:middle;"> <?= $levelNames[$movie['level']] ?? '' ?></p>
        <p>片長：<?= (int)$movie['length'] ?> 分鐘</p>
        <p>上映日期：<?= htmlspecialchars($movie['ondate']) ?></p>
        <p>發行商：<?= htmlspecialchars($movie['publish']) ?></p>
        <p>導演：<?= htmlspecialchars($movie['director']) ?></p>
        <hr>
        <div class="ct">
            <button onclick="lo('index.php')">院線片清單</button>
        </div>
    </div>
</div>
