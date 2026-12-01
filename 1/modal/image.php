<h3 class="cent">新增校園映象圖片</h3>
<hr>
<form action="./api/add.php" method="post" enctype="multipart/form-data">
    <table style="margin:auto;">
        <tr>
            <td>校園映象圖片：</td>
            <td><input type="file" name="img" required></td>
        </tr>
    </table>
    <div class="cent" style="margin-top:15px;">
        <input type="hidden" name="table" value="image">
        <input type="submit" value="新增" class="btn">
        <input type="reset" value="重置" class="btn">
    </div>
</form>
