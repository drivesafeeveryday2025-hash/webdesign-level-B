<fieldset>
    <legend>會員註冊</legend>
    <p style="color:red;">*請設定您要註冊的帳號及密碼（最長12個字元）</p>
    <table>
        <tr><td class="clo">Step1:登入帳號</td><td><input type="text" id="acc" maxlength="12"></td></tr>
        <tr><td class="clo">Step2:登入密碼</td><td><input type="password" id="pw" maxlength="12"></td></tr>
        <tr><td class="clo">Step3:再次確認密碼</td><td><input type="password" id="pw2" maxlength="12"></td></tr>
        <tr><td class="clo">Step4:信箱(忘記密碼時使用)</td><td><input type="text" id="email"></td></tr>
        <tr>
            <td colspan="2">
                <button onclick="reg()">註冊</button>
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
    if (!acc || !pw || !pw2 || !email) {
        alert("不可空白");
        return;
    }
    if (pw !== pw2) {
        alert("密碼錯誤");
        return;
    }
    fetch('./api/chk_acc.php', {
        method: 'POST',
        body: new URLSearchParams({ acc })
    }).then(r => r.text()).then(res => {
        if (parseInt(res, 10) > 0) {
            alert("帳號重複");
        } else {
            fetch('./api/reg.php', {
                method: 'POST',
                body: new URLSearchParams({ acc, pw, email })
            }).then(() => {
                alert("註冊完成，歡迎加入");
                clearReg();
            });
        }
    });
}
</script>
