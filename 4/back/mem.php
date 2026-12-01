<h2 class="ct">會員管理</h2>
<table class="all">
    <tr class="tt ct">
        <td>姓名</td>
        <td>會員帳號</td>
        <td>註冊日期</td>
        <td>操作</td>
    </tr>
    <?php foreach ($Mem->all() as $row): ?>
        <tr class="pp ct">
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['acc']) ?></td>
            <td><?= htmlspecialchars($row['regdate']) ?></td>
            <td>
                <button onclick="lo('?do=edit_mem&id=<?= $row['id'] ?>')">修改</button>
                <button onclick="del('member', <?= $row['id'] ?>)">刪除</button>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
