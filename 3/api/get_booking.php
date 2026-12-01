<?php
include_once "../base.php";
$movieId = (int)($_POST['movie'] ?? 0);
$date = $_POST['date'] ?? '';
$session = $_POST['session'] ?? '';
$movie = $Movie->find($movieId);
if (!$movie) exit;

$orders = $Orders->all(['movie' => $movie['name'], 'date' => $date, 'session' => $session]);
$occupied = [];
foreach ($orders as $ord) {
    $seats = @unserialize($ord['seats']);
    if (is_array($seats)) {
        $occupied = array_merge($occupied, $seats);
    }
}
?>
<div style="padding:16px;">
    <h3 class="ct" style="color:#ffd666;">選擇座位（最多4張）</h3>
    <div class="seat-room">
        <?php for ($i = 0; $i < 20; $i++):
            $row = (int)floor($i / 5) + 1;
            $col = ($i % 5) + 1;
            $isBooked = in_array($i, $occupied);
        ?>
            <div class="seat">
                <div><?= $row ?>排<?= $col ?>號</div>
                <img src="./icon/<?= $isBooked ? '03D03.png' : '03D02.png' ?>" alt="座位">
                <?php if (!$isBooked): ?>
                    <input type="checkbox" class="chk" value="<?= $i ?>">
                <?php endif; ?>
            </div>
        <?php endfor; ?>
    </div>
    <div style="width:540px; margin:auto; background:#3d3d3d; padding:12px; border:1px solid #666;">
        <div>您選擇的電影是：<?= htmlspecialchars($movie['name']) ?></div>
        <div>您選擇的時刻是：<?= htmlspecialchars($date) ?> <?= htmlspecialchars($session) ?></div>
        <div>您已經勾選 <span id="tickets" style="color:#ffd666; font-weight:bold;">0</span> 張票，最多可以購買4張票</div>
        <div class="ct" style="margin-top:12px;">
            <button onclick="prevStep()">上一步</button>
            <button onclick="submitOrder('<?= htmlspecialchars($movie['name'], ENT_QUOTES) ?>', '<?= htmlspecialchars($date, ENT_QUOTES) ?>', '<?= htmlspecialchars($session, ENT_QUOTES) ?>')">訂購</button>
        </div>
    </div>
</div>
