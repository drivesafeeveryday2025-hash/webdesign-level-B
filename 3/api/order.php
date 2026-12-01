<?php
include_once "../base.php";
$seats = $_POST['seats'] ?? [];
$qt = count($seats);
if ($qt === 0) exit;

sort($seats, SORT_NUMERIC);
$maxId = $Orders->max('id') + 1;
$no = date("Ymd") . sprintf("%04d", $maxId);

$Orders->save([
    'no' => $no,
    'movie' => $_POST['movie'] ?? '',
    'date' => $_POST['date'] ?? date('Y-m-d'),
    'session' => $_POST['session'] ?? '',
    'qt' => $qt,
    'seats' => serialize($seats),
]);
?>
<div style="width:540px; margin:20px auto; background:#3d3d3d; padding:18px; border:1px solid #ffd666;">
    <h3 class="ct" style="color:#ffd666;">感謝您的訂購，您的訂單編號是：<?= htmlspecialchars($no) ?></h3>
    <table class="back-table">
        <tr><td width="30%">電影名稱：</td><td><?= htmlspecialchars($_POST['movie'] ?? '') ?></td></tr>
        <tr><td>日期：</td><td><?= htmlspecialchars($_POST['date'] ?? '') ?></td></tr>
        <tr><td>場次時間：</td><td><?= htmlspecialchars($_POST['session'] ?? '') ?></td></tr>
        <tr>
            <td>座位：</td>
            <td>
                <?php foreach ($seats as $seat):
                    $r = (int)floor($seat / 5) + 1;
                    $c = ($seat % 5) + 1;
                    echo "{$r}排{$c}號<br>";
                endforeach; ?>
                共 <?= $qt ?> 張電影票
            </td>
        </tr>
    </table>
    <div class="ct" style="margin-top:14px;">
        <button onclick="lo('index.php')">確認</button>
    </div>
</div>
