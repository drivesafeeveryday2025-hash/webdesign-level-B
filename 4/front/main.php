<?php
$type = (int)($_GET['type'] ?? 0);
if ($type == 0) {
    $nav = "全部商品";
    $rows = $Goods->all(['sh' => 1]);
} else {
    $t = $Type->find($type);
    if ($t && $t['big_id'] == 0) {
        $nav = $t['name'];
        $rows = $Goods->all(['sh' => 1, 'big' => $type]);
    } else if ($t) {
        $big = $Type->find($t['big_id']);
        $nav = ($big['name'] ?? '') . " &gt; " . $t['name'];
        $rows = $Goods->all(['sh' => 1, 'mid' => $type]);
    } else {
        $nav = "全部商品";
        $rows = $Goods->all(['sh' => 1]);
    }
}
?>
<h2><?= $nav ?></h2>
<?php foreach ($rows as $row): ?>
    <div class="goods-card">
        <div class="goods-img">
            <a href="?do=detail&id=<?= $row['id'] ?>">
                <img src="./img/<?= htmlspecialchars($row['img']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
            </a>
        </div>
        <div class="goods-info">
            <div class="row title-row"><?= htmlspecialchars($row['name']) ?></div>
            <div class="row" style="display:flex; justify-content:space-between; align-items:center;">
                <span>價錢：<?= number_format($row['price']) ?></span>
                <a href="?do=buycart&id=<?= $row['id'] ?>&qt=1"><img src="./icon/0402.jpg" alt="我要購買" style="height:28px;"></a>
            </div>
            <div class="row">規格：<?= htmlspecialchars($row['spec']) ?></div>
            <div class="row">簡介：<?= htmlspecialchars(mb_substr($row['intro'], 0, 30)) ?>...</div>
        </div>
    </div>
<?php endforeach; ?>
