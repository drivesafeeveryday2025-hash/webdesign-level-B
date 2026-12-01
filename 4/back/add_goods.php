<h2 class="ct">新增商品</h2>
<form action="./api/save_goods.php" method="post" enctype="multipart/form-data">
    <table class="all" style="width:85%; margin:auto;">
        <tr><td class="tt ct">所屬大分類</td><td class="pp"><select name="big" id="big" onchange="getMids()"></select></td></tr>
        <tr><td class="tt ct">所屬中分類</td><td class="pp"><select name="mid" id="mid"></select></td></tr>
        <tr><td class="tt ct">商品編號</td><td class="pp">完成分類後自動分配</td></tr>
        <tr><td class="tt ct">商品名稱</td><td class="pp"><input type="text" name="name" required></td></tr>
        <tr><td class="tt ct">商品價格</td><td class="pp"><input type="number" name="price" required></td></tr>
        <tr><td class="tt ct">規格</td><td class="pp"><input type="text" name="spec" required></td></tr>
        <tr><td class="tt ct">庫存量</td><td class="pp"><input type="number" name="stock" required></td></tr>
        <tr><td class="tt ct">商品圖片</td><td class="pp"><input type="file" name="img"></td></tr>
        <tr><td class="tt ct">商品介紹</td><td class="pp"><textarea name="intro" style="width:90%; height:70px;"></textarea></td></tr>
    </table>
    <div class="ct" style="margin-top:12px;">
        <input type="submit" value="新增">
        <input type="reset" value="重置">
        <button type="button" onclick="lo('?do=th')">返回</button>
    </div>
</form>
<script>
fetch('./api/get_types.php?big_id=0').then(r => r.text()).then(html => {
    document.getElementById('big').innerHTML = html;
    getMids();
});
function getMids() {
    const bigId = document.getElementById('big').value;
    fetch('./api/get_types.php?big_id=' + bigId).then(r => r.text()).then(html => {
        document.getElementById('mid').innerHTML = html;
    });
}
</script>
