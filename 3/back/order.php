<div class="rb" style="padding:14px;">
    <h3 class="ct" style="color:#ffd666;">訂單清單</h3>
    <div style="margin-bottom:10px;">
        快速刪除：
        <label><input type="radio" name="type" value="date" checked> 依日期</label>
        <input type="text" id="date" placeholder="YYYY-MM-DD" style="width:110px;">
        <label><input type="radio" name="type" value="movie"> 依電影</label>
        <select id="movie">
            <?php
            $ordMovies = q("SELECT DISTINCT `movie` FROM `orders`");
            foreach ($ordMovies as $om):
            ?>
                <option value="<?= htmlspecialchars($om['movie']) ?>"><?= htmlspecialchars($om['movie']) ?></option>
            <?php endforeach; ?>
        </select>
        <button onclick="fastDel()">刪除</button>
    </div>

    <table class="back-table">
        <tr>
            <th>訂單編號</th>
            <th>電影名稱</th>
            <th>日期</th>
            <th>場次時間</th>
            <th>訂購數量</th>
            <th>訂購位置</th>
            <th>操作</th>
        </tr>
        <?php foreach ($Orders->all(" ORDER BY `no` DESC") as $row):
            $seats = @unserialize($row['seats']) ?: [];
        ?>
            <tr>
                <td><?= htmlspecialchars($row['no']) ?></td>
                <td><?= htmlspecialchars($row['movie']) ?></td>
                <td><?= htmlspecialchars($row['date']) ?></td>
                <td><?= htmlspecialchars($row['session']) ?></td>
                <td><?= (int)$row['qt'] ?></td>
                <td>
                    <?php foreach ($seats as $s) {
                        echo ((int)floor($s / 5) + 1) . '排' . (($s % 5) + 1) . '號<br>';
                    } ?>
                </td>
                <td><button onclick="del('orders', <?= $row['id'] ?>)">刪除</button></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<script>
function fastDel() {
    const type = document.querySelector('input[name="type"]:checked').value;
    const target = document.getElementById(type).value.trim();
    if (!target) {
        alert('請輸入或選擇刪除條件');
        return;
    }
    if (confirm('您確定要刪除 ' + target + ' 的相關訂單嗎？')) {
        fetch('./api/fast_del.php', {
            method: 'POST',
            body: new URLSearchParams({ type, target })
        }).then(() => location.reload());
    }
}
</script>
