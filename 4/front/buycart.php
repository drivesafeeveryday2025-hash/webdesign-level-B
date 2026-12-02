<?php
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $qt = max(1, (int)($_GET['qt'] ?? 1));
    $_SESSION['cart'][$id] = $qt;
}
if (isset($_GET['del'])) {
    unset($_SESSION['cart'][(int)$_GET['del']]);
}
if (!isset($_SESSION['mem'])) {
    to("?do=login");
}
?>
<h2 class="ct"><?= htmlspecialchars($_SESSION['mem']) ?> 的購物車</h2>
<?php if (empty($_SESSION['cart'])): ?>
    <h3 class="ct">購物車是空的</h3>
<?php else: ?>
    <table class="all">
        <tr class="tt ct">
            <td>編號</td>
            <td>商品名稱</td>
            <td>數量</td>
            <td>庫存量</td>
            <td>單價</td>
            <td>小計</td>
            <td>刪除</td>
        </tr>
        <?php foreach ($_SESSION['cart'] as $id => $qt):
            $g = $Goods->find($id);
            if (!$g) continue;
        ?>
            <tr class="pp ct">
                <td><?= htmlspecialchars($g['no']) ?></td>
                <td><?= htmlspecialchars($g['name']) ?></td>
                <td><?= (int)$qt ?></td>
                <td><?= (int)$g['stock'] ?></td>
                <td><?= number_format($g['price']) ?></td>
                <td><?= number_format($g['price'] * $qt) ?></td>
                <td><a href="?do=buycart&del=<?= $id ?>"><img src="./icon/0415.jpg" alt="刪除"></a></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <div class="ct" style="margin-top:15px;">
        <a href="index.php"><img src="./icon/0411.jpg" alt="繼續選購商品"></a>
        <a href="?do=checkout"><img src="./icon/0412.jpg" alt="進入結帳櫃檯"></a>
    </div>
<?php endif; ?>
