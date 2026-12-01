<h3 class="cent">新增最新消息資料</h3>
<hr>
<form action="./api/add.php" method="post">
    <table style="margin:auto;">
        <tr>
            <td>最新消息資料：</td>
            <td><textarea name="text" style="width:300px; height:120px;" required></textarea></td>
        </tr>
    </table>
    <div class="cent" style="margin-top:15px;">
        <input type="hidden" name="table" value="news">
        <input type="submit" value="新增" class="btn">
        <input type="reset" value="重置" class="btn">
    </div>
</form>
