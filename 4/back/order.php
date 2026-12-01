<h2 class="ct">訂單管理</h2>
<table class="all">
    <tr class="tt ct">
        <td>訂單編號</td>
        <td>金額</td>
        <td>會員帳號</td>
        <td>姓名</td>
        <td>下單時間</td>
        <td>操作</td>
    </tr>
    <?php foreach ($Ord->all(" ORDER BY `id` DESC") as $row): ?>
        <tr class="pp ct">
            <td><a href="?do=order_detail&id=<?= $row['id'] ?>"><?= htmlspecialchars($row['no']) ?></a></td>
            <td><?= number_format($row['total']) ?></td>
            <td><?= htmlspecialchars($row['acc']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['orddate']) ?></td>
            <td><button onclick="del('ord', <?= $row['id'] ?>)">刪除</button></td>
        </tr>
    <?php endforeach; ?>
</table>
