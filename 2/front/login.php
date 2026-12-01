<fieldset>
    <legend>會員登入</legend>
    <table>
        <tr><td class="clo">帳號</td><td><input type="text" id="acc"></td></tr>
        <tr><td class="clo">密碼</td><td><input type="password" id="pw"></td></tr>
        <tr>
            <td>
                <button onclick="login()">登入</button>
                <button onclick="document.getElementById('acc').value='';document.getElementById('pw').value='';">清除</button>
            </td>
            <td style="text-align:right;">
                <a href="?do=forget">忘記密碼</a> |
                <a href="?do=reg">尚未註冊</a>
            </td>
        </tr>
    </table>
</fieldset>
<script>
function login() {
    const acc = document.getElementById('acc').value.trim();
    const pw = document.getElementById('pw').value.trim();
    fetch('./api/chk_acc.php', {
        method: 'POST',
        body: new URLSearchParams({ acc })
    }).then(r => r.text()).then(res => {
        if (parseInt(res, 10) === 0) {
            alert("查無帳號");
        } else {
            fetch('./api/chk_pw.php', {
                method: 'POST',
                body: new URLSearchParams({ acc, pw })
            }).then(r => r.text()).then(ok => {
                if (parseInt(ok, 10) === 1) {
                    location.href = (acc === 'admin') ? 'back.php' : 'index.php';
                } else {
                    alert("密碼錯誤");
                }
            });
        }
    });
}
</script>
