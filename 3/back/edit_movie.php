<?php
$id = (int)($_GET['id'] ?? 0);
$movie = $Movie->find($id);
if (!$movie) {
    echo "<p class='ct'>查無電影</p>";
    return;
}
$dateParts = explode('-', $movie['ondate']);
?>
<div class="rb" style="padding:14px;">
    <h3 class="ct" style="color:#ffd666;">編輯院線片</h3>
    <form action="./api/edit_movie.php" method="post" enctype="multipart/form-data">
        <table class="back-table" style="width:85%; margin:auto;">
            <tr><td>片名</td><td><input type="text" name="name" value="<?= htmlspecialchars($movie['name']) ?>" required style="width:90%;"></td></tr>
            <tr>
                <td>分級</td>
                <td>
                    <select name="level">
                        <?php foreach ($levelNames as $k => $v): ?>
                            <option value="<?= $k ?>" <?= $movie['level'] == $k ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr><td>片長</td><td><input type="number" name="length" value="<?= (int)$movie['length'] ?>" required></td></tr>
            <tr>
                <td>上映日期</td>
                <td>
                    <select name="year">
                        <?php for ($y = (int)date('Y') - 1; $y <= (int)date('Y') + 1; $y++): ?>
                            <option value="<?= $y ?>" <?= $y == (int)($dateParts[0] ?? date('Y')) ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select> 年
                    <select name="month">
                        <?php for ($m = 1; $m <= 12; $m++): $mm = sprintf('%02d', $m); ?>
                            <option value="<?= $mm ?>" <?= $mm == ($dateParts[1] ?? date('m')) ? 'selected' : '' ?>><?= $m ?></option>
                        <?php endfor; ?>
                    </select> 月
                    <select name="day">
                        <?php for ($d = 1; $d <= 31; $d++): $dd = sprintf('%02d', $d); ?>
                            <option value="<?= $dd ?>" <?= $dd == ($dateParts[2] ?? date('d')) ? 'selected' : '' ?>><?= $d ?></option>
                        <?php endfor; ?>
                    </select> 日
                </td>
            </tr>
            <tr><td>發行商</td><td><input type="text" name="publish" value="<?= htmlspecialchars($movie['publish']) ?>" required style="width:90%;"></td></tr>
            <tr><td>導演</td><td><input type="text" name="director" value="<?= htmlspecialchars($movie['director']) ?>" required style="width:90%;"></td></tr>
            <tr><td>預告影片</td><td><input type="file" name="trailer"> (目前：<?= htmlspecialchars($movie['trailer']) ?>)</td></tr>
            <tr><td>電影海報</td><td><input type="file" name="poster"> (目前：<?= htmlspecialchars($movie['poster']) ?>)</td></tr>
            <tr><td>劇情簡介</td><td><textarea name="intro" style="width:90%; height:70px;" required><?= htmlspecialchars($movie['intro']) ?></textarea></td></tr>
        </table>
        <div class="ct" style="margin-top:12px;">
            <input type="hidden" name="id" value="<?= $movie['id'] ?>">
            <input type="submit" value="修改">
            <input type="reset" value="重置">
        </div>
    </form>
</div>
