<h3 class="cent">新增主選單</h3>
<hr>
<form action="./api/add.php" method="post">
    <table style="margin:auto;">
        <tr>
            <td>主選單名稱：</td>
            <td><input type="text" name="text" required></td>
        </tr>
        <tr>
            <td>選單連結網址：</td>
            <td><input type="text" name="href" required></td>
        </tr>
    </table>
    <div class="cent" style="margin-top:15px;">
        <input type="hidden" name="table" value="menu">
        <input type="submit" value="新增" class="btn">
        <input type="reset" value="重置" class="btn">
    </div>
</form>
