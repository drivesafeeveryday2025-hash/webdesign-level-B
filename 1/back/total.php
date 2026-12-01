<div>
    <p class="t cent">進站總人數管理</p>
    <form method="post" action="./api/edit_info.php">
        <table class="back-table" style="width:60%; margin:20px auto;">
            <tr>
                <td class="yel" width="50%">進站總人數 :</td>
                <td><input type="number" name="total" value="<?= $Total->find(1)['total'] ?? 0 ?>"></td>
            </tr>
        </table>
        <div class="cent" style="margin-top:20px;">
            <input type="hidden" name="table" value="total">
            <input type="submit" value="修改確定" class="btn">
            <input type="reset" value="重置" class="btn">
        </div>
    </form>
</div>
