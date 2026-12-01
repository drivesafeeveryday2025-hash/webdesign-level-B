<div>
    <p class="t cent">頁尾版權資料管理</p>
    <form method="post" action="./api/edit_info.php">
        <table class="back-table" style="width:80%; margin:20px auto;">
            <tr>
                <td class="yel" width="40%">頁尾版權資料 :</td>
                <td><input type="text" name="bottom" value="<?= htmlspecialchars($Bottom->find(1)['bottom'] ?? '') ?>" style="width:95%;"></td>
            </tr>
        </table>
        <div class="cent" style="margin-top:20px;">
            <input type="hidden" name="table" value="bottom">
            <input type="submit" value="修改確定" class="btn">
            <input type="reset" value="重置" class="btn">
        </div>
    </form>
</div>
