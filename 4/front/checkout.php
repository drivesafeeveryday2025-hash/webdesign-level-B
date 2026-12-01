<?php
if (!isset($_SESSION['mem'])) {
    to("?do=login");
}
if (empty($_SESSION['cart'])) {
    to("?do=buycart");
}
$mem = $Mem->find(['acc' => $_SESSION['mem']]);
?>
<h2 class="ct">填寫資料</h2>
<form action="./api/order.php" method="post" onsubmit="alert('訂購成功\n感謝您的選購');">
    <table class="all">
        <tr><td class="tt ct" width="25%">登入帳號</td><td class="pp"><?= htmlspecialchars($mem['acc'] ?? '') ?></td></tr>
        <tr><td class="tt ct">姓名</td><td class="pp"><input type="text" name="name" value="<?= htmlspecialchars($mem['name'] ?? '') ?>" required></td></tr>
        <tr><td class="tt ct">電子信箱</td><td class="pp"><input type="email" name="email" value="<?= htmlspecialchars($mem['email'] ?? '') ?>" required></td></tr>
        <tr><td class="tt ct">聯絡地址</td><td class="pp"><input type="text" name="addr" value="<?= htmlspecialchars($mem['addr'] ?? '') ?>" style="width:90%;" required></td></tr>
        <tr><td class="tt ct">聯絡電話</td><td class="pp"><input type="text" name="tel" value="<?= htmlspecialchars($mem['tel'] ?? '') ?>" required></td></tr>
    </table>

    <table class="all" style="margin-top:12px;">
        <tr class="tt ct">
            <td>商品名稱</td>
            <td>編號</td>
            <td>數量</td>
            <td>單價</td>
            <td>小計</td>
        </tr>
        <?php
        $sum = 0;
        foreach ($_SESSION['cart'] as $id => $qt):
            $g = $Goods->find($id);
            if (!$g) continue;
            $sub = $g['price'] * $qt;
            $sum += $sub;
        ?>
            <tr class="pp ct">
                <td><?= htmlspecialchars($g['name']) ?></td>
                <td><?= htmlspecialchars($g['no']) ?></td>
                <td><?= (int)$qt ?></td>
                <td><?= number_format($g['price']) ?></td>
                <td><?= number_format($sub) ?></td>
            </tr>
        <?php endforeach; ?>
        <tr class="tt ct">
            <td colspan="5">總價：<?= number_format($sum) ?></td>
        </tr>
    </table>
    <div class="ct" style="margin-top:15px;">
        <input type="hidden" name="total" value="<?= $sum ?>">
        <input type="submit" value="確定送出">
        <button type="button" onclick="lo('?do=buycart')">返回修改訂單</button>
    </div>
</form>
