<h2 class="ct">會員註冊</h2>
<table class="all" style="width:85%; margin:auto;">
    <tr><td class="tt ct" width="25%">姓名</td><td class="pp"><input type="text" id="name"></td></tr>
    <tr>
        <td class="tt ct">帳號</td>
        <td class="pp">
            <input type="text" id="acc">
            <button type="button" onclick="chkAcc()">檢測帳號</button>
        </td>
    </tr>
    <tr><td class="tt ct">密碼</td><td class="pp"><input type="password" id="pw"></td></tr>
    <tr><td class="tt ct">電話</td><td class="pp"><input type="text" id="tel"></td></tr>
    <tr><td class="tt ct">住址</td><td class="pp"><input type="text" id="addr" style="width:90%;"></td></tr>
    <tr><td class="tt ct">電子信箱</td><td class="pp"><input type="text" id="email"></td></tr>
</table>
<div class="ct" style="margin-top:12px;">
    <button onclick="reg()">註冊</button>
    <button onclick="document.querySelectorAll('input').forEach(i=>i.value='')">重置</button>
</div>
<script>
function chkAcc() {
    const acc = document.getElementById('acc').value.trim();
    fetch('./api/chk_acc.php', {
        method: 'POST',
        body: new URLSearchParams({ acc })
    }).then(r => r.text()).then(res => {
        alert(parseInt(res, 10) > 0 || acc === 'admin' ? '帳號已被使用' : '此帳號可使用');
    });
}
function reg() {
    const data = {
        name: document.getElementById('name').value.trim(),
        acc: document.getElementById('acc').value.trim(),
        pw: document.getElementById('pw').value.trim(),
        tel: document.getElementById('tel').value.trim(),
        addr: document.getElementById('addr').value.trim(),
        email: document.getElementById('email').value.trim(),
    };
    if (Object.values(data).some(v => v === '')) {
        alert('不可空白');
        return;
    }
    fetch('./api/chk_acc.php', {
        method: 'POST',
        body: new URLSearchParams({ acc: data.acc })
    }).then(r => r.text()).then(res => {
        if (parseInt(res, 10) > 0 || data.acc === 'admin') {
            alert('帳號已被使用');
        } else {
            fetch('./api/reg.php', {
                method: 'POST',
                body: new URLSearchParams(data)
            }).then(() => {
                alert('註冊成功');
                lo('?do=login');
            });
        }
    });
}
</script>
