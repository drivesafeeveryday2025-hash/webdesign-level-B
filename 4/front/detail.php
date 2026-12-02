<?php
$id = (int)($_GET['id'] ?? 0);
$row = $Goods->find($id);
if (!$row) {
    echo "<p class='ct'>查無商品資料</p>";
    return;
}
$big = $Type->find($row['big']);
$mid = $Type->find($row['mid']);
?>
<h2 class="ct"><?= htmlspecialchars($row['name']) ?></h2>
<div class="goods-card">
    <div class="goods-img" style="width:280px;">
        <img src="./img/<?= htmlspecialchars($row['img']) ?>" style="max-width:250px; max-height:220px;">
    </div>
    <div class="goods-info">
        <div class="row">分類：<?= htmlspecialchars(($big['name'] ?? '') . ' > ' . ($mid['name'] ?? '')) ?></div>
        <div class="row">編號：<?= htmlspecialchars($row['no']) ?></div>
        <div class="row">價格：<?= number_format($row['price']) ?></div>
        <div class="row">詳細說明：<?= nl2br(htmlspecialchars($row['intro'])) ?></div>
        <div class="row">庫存量：<?= (int)$row['stock'] ?></div>
    </div>
</div>
<div class="ct tt" style="padding:8px;">
    購買數量：
    <input type="number" id="qt" value="1" min="1" max="<?= max(1, (int)$row['stock']) ?>" style="width:60px;">
    <button onclick="buy(<?= $row['id'] ?>)">我要購買</button>
    <button onclick="lo('index.php')">返回</button>
</div>
<script>
function buy(id) {
    const qt = document.getElementById('qt').value;
    lo('?do=buycart&id=' + id + '&qt=' + qt);
}
</script>
