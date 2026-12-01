<h3 class="cent">新增管理者帳號</h3>
<hr>
<form action="./api/add.php" method="post" onsubmit="if(this.pw.value!==this.pw2.value){alert('密碼與確認密碼不符');return false;}">
    <table style="margin:auto;">
        <tr>
            <td>帳號：</td>
            <td><input type="text" name="acc" required></td>
        </tr>
        <tr>
            <td>密碼：</td>
            <td><input type="password" name="pw" required></td>
        </tr>
        <tr>
            <td>確認密碼：</td>
            <td><input type="password" name="pw2" required></td>
        </tr>
    </table>
    <div class="cent" style="margin-top:15px;">
        <input type="hidden" name="table" value="admin">
        <input type="submit" value="新增" class="btn">
        <input type="reset" value="重置" class="btn">
    </div>
</form>
