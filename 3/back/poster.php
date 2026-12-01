<div class="rb" style="padding:14px;">
    <h3 class="ct" style="color:#ffd666;">預告片清單</h3>
    <form action="./api/edit_poster.php" method="post">
        <table class="back-table">
            <tr>
                <th>預告片海報</th>
                <th>預告片片名</th>
                <th>預告片排序</th>
                <th>操作</th>
            </tr>
            <?php
            $rows = $Poster->all(" ORDER BY `rank`");
            $count = count($rows);
            foreach ($rows as $idx => $row):
                $prevId = $idx > 0 ? $rows[$idx - 1]['id'] : $row['id'];
                $nextId = $idx < $count - 1 ? $rows[$idx + 1]['id'] : $row['id'];
            ?>
                <tr>
                    <td><img src="./img/<?= htmlspecialchars($row['img']) ?>" style="width:68px; height:90px; object-fit:cover;"></td>
                    <td><input type="text" name="name[]" value="<?= htmlspecialchars($row['name']) ?>"></td>
                    <td>
                        <button type="button" onclick="sw('poster', <?= $row['id'] ?>, <?= $prevId ?>)">往上</button>
                        <button type="button" onclick="sw('poster', <?= $row['id'] ?>, <?= $nextId ?>)">往下</button>
                    </td>
                    <td>
                        <label><input type="checkbox" name="sh[]" value="<?= $row['id'] ?>" <?= $row['sh'] == 1 ? 'checked' : '' ?>>顯示</label>
                        <label><input type="checkbox" name="del[]" value="<?= $row['id'] ?>">刪除</label>
                        <select name="ani[]">
                            <option value="1" <?= $row['ani'] == 1 ? 'selected' : '' ?>>淡入淡出</option>
                            <option value="2" <?= $row['ani'] == 2 ? 'selected' : '' ?>>縮放</option>
                            <option value="3" <?= $row['ani'] == 3 ? 'selected' : '' ?>>滑入滑出</option>
                        </select>
                        <input type="hidden" name="id[]" value="<?= $row['id'] ?>">
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <div class="ct" style="margin-top:10px;">
            <input type="submit" value="編輯確定">
            <input type="reset" value="重置">
        </div>
    </form>

    <hr style="margin:20px 0;">
    <h3 class="ct" style="color:#ffd666;">新增預告片海報</h3>
    <form action="./api/add_poster.php" method="post" enctype="multipart/form-data">
        <table style="margin:auto;">
            <tr>
                <td>預告片海報：<input type="file" name="poster" required></td>
                <td>預告片片名：<input type="text" name="name" required></td>
            </tr>
        </table>
        <div class="ct" style="margin-top:10px;">
            <input type="submit" value="新增">
            <input type="reset" value="重置">
        </div>
    </form>
</div>
