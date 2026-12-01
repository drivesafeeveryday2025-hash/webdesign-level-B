<div class="rb" style="padding:14px;">
    <h3 class="ct" style="color:#ffd666;">新增院線片</h3>
    <form action="./api/add_movie.php" method="post" enctype="multipart/form-data">
        <table class="back-table" style="width:85%; margin:auto;">
            <tr><td>片名</td><td><input type="text" name="name" required style="width:90%;"></td></tr>
            <tr>
                <td>分級</td>
                <td>
                    <select name="level">
                        <option value="1">普遍級</option>
                        <option value="2">保護級</option>
                        <option value="3">輔導級</option>
                        <option value="4">限制級</option>
                    </select>
                </td>
            </tr>
            <tr><td>片長</td><td><input type="number" name="length" value="100" required></td></tr>
            <tr>
                <td>上映日期</td>
                <td>
                    <select name="year">
                        <?php for ($y = (int)date('Y') - 1; $y <= (int)date('Y') + 1; $y++): ?>
                            <option value="<?= $y ?>" <?= $y == (int)date('Y') ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select> 年
                    <select name="month">
                        <?php for ($m = 1; $m <= 12; $m++): $mm = sprintf('%02d', $m); ?>
                            <option value="<?= $mm ?>" <?= $mm == date('m') ? 'selected' : '' ?>><?= $m ?></option>
                        <?php endfor; ?>
                    </select> 月
                    <select name="day">
                        <?php for ($d = 1; $d <= 31; $d++): $dd = sprintf('%02d', $d); ?>
                            <option value="<?= $dd ?>" <?= $dd == date('d') ? 'selected' : '' ?>><?= $d ?></option>
                        <?php endfor; ?>
                    </select> 日
                </td>
            </tr>
            <tr><td>發行商</td><td><input type="text" name="publish" required style="width:90%;"></td></tr>
            <tr><td>導演</td><td><input type="text" name="director" required style="width:90%;"></td></tr>
            <tr><td>預告影片</td><td><input type="file" name="trailer"></td></tr>
            <tr><td>電影海報</td><td><input type="file" name="poster" required></td></tr>
            <tr><td>劇情簡介</td><td><textarea name="intro" style="width:90%; height:70px;" required></textarea></td></tr>
        </table>
        <div class="ct" style="margin-top:12px;">
            <input type="submit" value="新增">
            <input type="reset" value="重置">
        </div>
    </form>
</div>
