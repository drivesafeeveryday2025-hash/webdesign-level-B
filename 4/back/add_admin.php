<h2 class="ct">新增管理帳號</h2>
<form action="./api/save_admin.php" method="post">
    <table class="all" style="width:75%; margin:auto;">
        <tr><td class="tt ct">帳號</td><td class="pp"><input type="text" name="acc" required></td></tr>
        <tr><td class="tt ct">密碼</td><td class="pp"><input type="password" name="pw" required></td></tr>
        <tr>
            <td class="tt ct">權限</td>
            <td class="pp">
                <div><label><input type="checkbox" name="pr[]" value="1"> 商品分類與管理</label></div>
                <div><label><input type="checkbox" name="pr[]" value="2"> 訂單管理</label></div>
                <div><label><input type="checkbox" name="pr[]" value="3"> 會員管理</label></div>
                <div><label><input type="checkbox" name="pr[]" value="4"> 頁尾版權管理</label></div>
                <div><label><input type="checkbox" name="pr[]" value="5"> 最新消息管理</label></div>
            </td>
        </tr>
    </table>
    <div class="ct" style="margin-top:12px;">
        <input type="submit" value="新增">
        <input type="reset" value="重置">
    </div>
</form>
