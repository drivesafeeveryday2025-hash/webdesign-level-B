<?php
$row = $Goods->find((int)($_GET['id'] ?? 0));
if (!$row) { echo "<p class='ct'>查無商品</p>"; return; }
?>
<h2 class="ct">修改商品</h2>
<form action="./api/save_goods.php" method="post" enctype="multipart/form-data">
    <table class="all" style="width:85%; margin:auto;">
        <tr><td class="tt ct">所屬大分類</td><td class="pp"><select name="big" id="big" onchange="getMids()"></select></td></tr>
        <tr><td class="tt ct">所屬中分類</td><td class="pp"><select name="mid" id="mid"></select></td></tr>
        <tr><td class="tt ct">商品編號</td><td class="pp"><?= htmlspecialchars($row['no']) ?></td></tr>
        <tr><td class="tt ct">商品名稱</td><td class="pp"><input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required></td></tr>
        <tr><td class="tt ct">商品價格</td><td class="pp"><input type="number" name="price" value="<?= (int)$row['price'] ?>" required></td></tr>
        <tr><td class="tt ct">規格</td><td class="pp"><input type="text" name="spec" value="<?= htmlspecialchars($row['spec']) ?>" required></td></tr>
        <tr><td class="tt ct">庫存量</td><td class="pp"><input type="number" name="stock" value="<?= (int)$row['stock'] ?>" required></td></tr>
        <tr><td class="tt ct">商品圖片</td><td class="pp"><input type="file" name="img"> (目前：<?= htmlspecialchars($row['img']) ?>)</td></tr>
        <tr><td class="tt ct">商品介紹</td><td class="pp"><textarea name="intro" style="width:90%; height:70px;"><?= htmlspecialchars($row['intro']) ?></textarea></td></tr>
    </table>
    <div class="ct" style="margin-top:12px;">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="submit" value="修改">
        <input type="reset" value="重置">
        <button type="button" onclick="lo('?do=th')">返回</button>
    </div>
</form>
<script>
const curBig = <?= (int)$row['big'] ?>;
const curMid = <?= (int)$row['mid'] ?>;
fetch('./api/get_types.php?big_id=0').then(r => r.text()).then(html => {
    const bigEl = document.getElementById('big');
    bigEl.innerHTML = html;
    bigEl.value = curBig;
    getMids(curMid);
});
function getMids(selectMid) {
    const bigId = document.getElementById('big').value;
    fetch('./api/get_types.php?big_id=' + bigId).then(r => r.text()).then(html => {
        const midEl = document.getElementById('mid');
        midEl.innerHTML = html;
        if (selectMid) midEl.value = selectMid;
    });
}
</script>
