<h3 class="cent">新增網站標題圖片</h3>
<hr>
<form action="./api/add.php" method="post" enctype="multipart/form-data">
    <table style="margin:auto;">
        <tr>
            <td>標題區圖片：</td>
            <td><input type="file" name="img" required></td>
        </tr>
        <tr>
            <td>標題區替代文字：</td>
            <td><input type="text" name="text" required></td>
        </tr>
    </table>
    <div class="cent" style="margin-top:15px;">
        <input type="hidden" name="table" value="title">
        <input type="submit" value="新增" class="btn">
        <input type="reset" value="重置" class="btn">
    </div>
</form>
