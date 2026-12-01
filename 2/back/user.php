<fieldset>
    <legend>帳號管理</legend>
    <form action="./api/edit_user.php" method="post">
        <table class="list-table" style="width:70%; margin:auto;">
            <tr>
                <th class="clo">帳號</th>
                <th class="clo">密碼</th>
                <th class="clo">刪除</th>
            </tr>
            <?php foreach ($User->all() as $row): if ($row['acc'] === 'admin') continue; ?>
                <tr>
                    <td><?= htmlspecialchars($row['acc']) ?></td>
                    <td><?= str_repeat('*', strlen($row['pw'])) ?></td>
                    <td class="ct"><input type="checkbox" name="del[]" value="<?= $row['id'] ?>"></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <div class="ct" style="margin-top:10px;">
            <input type="submit" value="確定刪除">
            <input type="reset" value="清空選取">
        </div>
    </form>

    <h3>新增會員</h3>
    <p style="color:red;">*請設定您要註冊的帳號及密碼（最長12個字元）</p>
    <table>
        <tr><td class="clo">Step1:登入帳號</td><td><input type="text" id="acc" maxlength="12"></td></tr>
        <tr><td class="clo">Step2:登入密碼</td><td><input type="password" id="pw" maxlength="12"></td></tr>
        <tr><td class="clo">Step3:再次確認密碼</td><td><input type="password" id="pw2" maxlength="12"></td></tr>
        <tr><td class="clo">Step4:信箱(忘記密碼時使用)</td><td><input type="text" id="email"></td></tr>
        <tr>
            <td colspan="2">
                <button onclick="reg()">新增</button>
                <button onclick="clearReg()">清除</button>
            </td>
        </tr>
    </table>
</fieldset>
<script>
function clearReg() {
    ['acc','pw','pw2','email'].forEach(id => document.getElementById(id).value = '');
}
function reg() {
    const acc = document.getElementById('acc').value.trim();
    const pw = document.getElementById('pw').value.trim();
    const pw2 = document.getElementById('pw2').value.trim();
    const email = document.getElementById('email').value.trim();
    if (!acc || !pw || !pw2 || !email) { alert("不可空白"); return; }
    if (pw !== pw2) { alert("密碼錯誤"); return; }
    fetch('./api/chk_acc.php', { method: 'POST', body: new URLSearchParams({ acc }) })
        .then(r => r.text())
        .then(res => {
            if (parseInt(res, 10) > 0) {
                alert("帳號重複");
            } else {
                fetch('./api/reg.php', { method: 'POST', body: new URLSearchParams({ acc, pw, email }) })
                    .then(() => location.reload());
            }
        });
}
</script>
