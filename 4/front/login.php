<?php
$a = rand(10, 99);
$b = rand(10, 99);
$_SESSION['ans'] = $a + $b;
?>
<h2>第一次購物</h2>
<p><a href="?do=reg" style="font-size:16px; font-weight:bold;">尚未註冊？請按此註冊會員</a></p>

<h2>會員登入</h2>
<table class="all" style="width:75%;">
    <tr><td class="tt ct" width="30%">帳號</td><td class="pp"><input type="text" id="acc"></td></tr>
    <tr><td class="tt ct">密碼</td><td class="pp"><input type="password" id="pw"></td></tr>
    <tr><td class="tt ct">驗證碼</td><td class="pp"><?= $a ?> + <?= $b ?> = <input type="text" id="ans" style="width:80px;"></td></tr>
</table>
<div class="ct" style="margin-top:12px;">
    <button onclick="login('member')">確認</button>
</div>
<script>
function login(table) {
    const acc = document.getElementById('acc').value.trim();
    const pw = document.getElementById('pw').value.trim();
    const ans = document.getElementById('ans').value.trim();
    fetch('./api/chk_pw.php', {
        method: 'POST',
        body: new URLSearchParams({ table, acc, pw, ans })
    }).then(r => r.text()).then(res => {
        if (res === 'ans_err') {
            alert('對不起，您輸入的驗證碼有誤請您重新登入');
            location.reload();
        } else if (res === 'ok') {
            location.href = (table === 'admin') ? 'back.php' : 'index.php';
        } else {
            alert('帳號或密碼錯誤');
            location.reload();
        }
    });
}
</script>
