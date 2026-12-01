<div class="rb" style="padding:14px;">
    <div style="margin-bottom:10px;">
        <button onclick="lo('?do=add_movie')">新增電影</button>
    </div>
    <table class="back-table">
        <tr>
            <th width="15%">海報</th>
            <th width="12%">分級</th>
            <th>電影資訊</th>
        </tr>
        <?php
        $rows = $Movie->all(" ORDER BY `rank`");
        $count = count($rows);
        foreach ($rows as $idx => $row):
            $prevId = $idx > 0 ? $rows[$idx - 1]['id'] : $row['id'];
            $nextId = $idx < $count - 1 ? $rows[$idx + 1]['id'] : $row['id'];
        ?>
            <tr>
                <td><img src="./img/<?= htmlspecialchars($row['poster']) ?>" style="width:72px; height:96px; object-fit:cover;"></td>
                <td><img src="./icon/03C0<?= $row['level'] ?>.png" style="height:26px;"></td>
                <td style="text-align:left;">
                    <div>
                        <strong>片名：<?= htmlspecialchars($row['name']) ?></strong> |
                        片長：<?= (int)$row['length'] ?> 分鐘 |
                        上映時間：<?= htmlspecialchars($row['ondate']) ?>
                    </div>
                    <div style="margin:6px 0;">
                        <button onclick="showMovie(<?= $row['id'] ?>)"><?= $row['sh'] == 1 ? '顯示' : '隱藏' ?></button>
                        <button onclick="sw('movie', <?= $row['id'] ?>, <?= $prevId ?>)">往上</button>
                        <button onclick="sw('movie', <?= $row['id'] ?>, <?= $nextId ?>)">往下</button>
                        <button onclick="lo('?do=edit_movie&id=<?= $row['id'] ?>')">編輯電影</button>
                        <button onclick="del('movie', <?= $row['id'] ?>)">刪除電影</button>
                    </div>
                    <div style="font-size:12px; color:#555;">劇情介紹：<?= htmlspecialchars($row['intro']) ?></div>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<script>
function showMovie(id) {
    fetch('./api/show_movie.php', {
        method: 'POST',
        body: new URLSearchParams({ id })
    }).then(() => location.reload());
}
</script>
