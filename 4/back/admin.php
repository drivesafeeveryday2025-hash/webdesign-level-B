<div class="ct">
    <button onclick="lo('?do=add_admin')">新增管理員</button>
</div>
<table class="all" style="width:75%; margin:12px auto;">
    <tr class="tt ct">
        <td>帳號</td>
        <td>密碼</td>
        <td>管理</td>
    </tr>
    <?php foreach ($Admin->all() as $row): ?>
        <tr class="pp ct">
            <td><?= htmlspecialchars($row['acc']) ?></td>
            <td><?= str_repeat('*', strlen($row['pw'])) ?></td>
            <td>
                <?php if ($row['acc'] === 'admin'): ?>
                    此帳號為最高權限
                <?php else: ?>
                    <button onclick="lo('?do=edit_admin&id=<?= $row['id'] ?>')">修改</button>
                    <button onclick="del('admin', <?= $row['id'] ?>)">刪除</button>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
