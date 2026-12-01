<h2 class="ct">編輯頁尾版權區</h2>
<form action="./api/edit_bot.php" method="post">
    <table class="all" style="width:85%; margin:auto;">
        <tr>
            <td class="tt ct" width="30%">頁尾宣告內容</td>
            <td class="pp"><input type="text" name="bottom" value="<?= htmlspecialchars($Bot->find(1)['bottom'] ?? '') ?>" style="width:95%;"></td>
        </tr>
    </table>
    <div class="ct" style="margin-top:12px;">
        <input type="submit" value="編輯">
        <input type="reset" value="重置">
    </div>
</form>
