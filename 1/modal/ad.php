<h3 class="cent">新增動態文字廣告</h3>
<hr>
<form action="./api/add.php" method="post">
    <table style="margin:auto;">
        <tr>
            <td>動態文字廣告：</td>
            <td><input type="text" name="text" style="width:280px;" required></td>
        </tr>
    </table>
    <div class="cent" style="margin-top:15px;">
        <input type="hidden" name="table" value="ad">
        <input type="submit" value="新增" class="btn">
        <input type="reset" value="重置" class="btn">
    </div>
</form>
