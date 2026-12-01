<?php
$ord = $Ord->find((int)($_GET['id'] ?? 0));
if (!$ord) { echo "<p class='ct'>查無訂單</p>"; return; }
$cart = @unserialize($ord['cart']) ?: [];
?>
<h2 class="ct">訂單編號 <span style="color:red;"><?= htmlspecialchars($ord['no']) ?></span> 的詳細資料</h2>
<table class="all">
    <tr><td class="tt ct" width="25%">登入帳號</td><td class="pp"><?= htmlspecialchars($ord['acc']) ?></td></tr>
    <tr><td class="tt ct">姓名</td><td class="pp"><?= htmlspecialchars($ord['name']) ?></td></tr>
    <tr><td class="tt ct">電子信箱</td><td class="pp"><?= htmlspecialchars($ord['email']) ?></td></tr>
    <tr><td class="tt ct">聯絡地址</td><td class="pp"><?= htmlspecialchars($ord['addr']) ?></td></tr>
    <tr><td class="tt ct">聯絡電話</td><td class="pp"><?= htmlspecialchars($ord['tel']) ?></td></tr>
</table>

<table class="all" style="margin-top:12px;">
    <tr class="tt ct">
        <td>商品名稱</td>
        <td>編號</td>
        <td>數量</td>
        <td>單價</td>
        <td>小計</td>
    </tr>
    <?php foreach ($cart as $gid => $qt):
        $g = $Goods->find($gid);
        if (!$g) continue;
    ?>
        <tr class="pp ct">
            <td><?= htmlspecialchars($g['name']) ?></td>
            <td><?= htmlspecialchars($g['no']) ?></td>
            <td><?= (int)$qt ?></td>
            <td><?= number_format($g['price']) ?></td>
            <td><?= number_format($g['price'] * $qt) ?></td>
        </tr>
    <?php endforeach; ?>
    <tr class="tt ct">
        <td colspan="5">總價：<?= number_format($ord['total']) ?></td>
    </tr>
</table>
<div class="ct" style="margin-top:12px;">
    <button onclick="lo('?do=order')">返回</button>
</div>
