<h2 class="ct">商品分類</h2>
<div class="ct">
    新增大分類 <input type="text" id="big">
    <button onclick="addType('big')">新增</button>
</div>
<div class="ct" style="margin-top:6px;">
    新增中分類
    <select id="bigs"></select>
    <input type="text" id="mid">
    <button onclick="addType('mid')">新增</button>
</div>

<table class="all" style="width:85%; margin:12px auto;">
    <?php foreach ($Type->all(['big_id' => 0]) as $big): ?>
        <tr class="tt">
            <td width="65%"><?= htmlspecialchars($big['name']) ?></td>
            <td class="ct">
                <button onclick="editType(<?= $big['id'] ?>, '<?= htmlspecialchars($big['name'], ENT_QUOTES) ?>')">修改</button>
                <button onclick="del('type', <?= $big['id'] ?>)">刪除</button>
            </td>
        </tr>
        <?php foreach ($Type->all(['big_id' => $big['id']]) as $mid): ?>
            <tr class="pp">
                <td style="padding-left:24px;"><?= htmlspecialchars($mid['name']) ?></td>
                <td class="ct">
                    <button onclick="editType(<?= $mid['id'] ?>, '<?= htmlspecialchars($mid['name'], ENT_QUOTES) ?>')">修改</button>
                    <button onclick="del('type', <?= $mid['id'] ?>)">刪除</button>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endforeach; ?>
</table>

<hr>
<h2 class="ct">商品管理</h2>
<div class="ct">
    <button onclick="lo('?do=add_goods')">新增商品</button>
</div>
<table class="all">
    <tr class="tt ct">
        <td>編號</td>
        <td>商品名稱</td>
        <td>庫存量</td>
        <td>狀態</td>
        <td>操作</td>
    </tr>
    <?php foreach ($Goods->all() as $g): ?>
        <tr class="pp ct">
            <td><?= htmlspecialchars($g['no']) ?></td>
            <td><?= htmlspecialchars($g['name']) ?></td>
            <td><?= (int)$g['stock'] ?></td>
            <td><?= $g['sh'] == 1 ? '販售中' : '已下架' ?></td>
            <td>
                <button onclick="lo('?do=edit_goods&id=<?= $g['id'] ?>')">修改</button>
                <button onclick="del('goods', <?= $g['id'] ?>)">刪除</button>
                <button onclick="sh(<?= $g['id'] ?>, 1)">上架</button>
                <button onclick="sh(<?= $g['id'] ?>, 0)">下架</button>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<script>
function getBigs() {
    fetch('./api/get_types.php?big_id=0')
        .then(r => r.text())
        .then(html => document.getElementById('bigs').innerHTML = html);
}
function addType(kind) {
    const name = document.getElementById(kind).value.trim();
    const bigId = (kind === 'big') ? 0 : document.getElementById('bigs').value;
    if (!name) return;
    fetch('./api/save_type.php', {
        method: 'POST',
        body: new URLSearchParams({ name, big_id: bigId })
    }).then(() => location.reload());
}
function editType(id, oldName) {
    const name = prompt('請輸入要修改的分類名稱：', oldName);
    if (name !== null && name.trim() !== '') {
        fetch('./api/save_type.php', {
            method: 'POST',
            body: new URLSearchParams({ id, name: name.trim() })
        }).then(() => location.reload());
    }
}
function sh(id, val) {
    fetch('./api/sh.php', {
        method: 'POST',
        body: new URLSearchParams({ id, sh: val })
    }).then(() => location.reload());
}
getBigs();
</script>
