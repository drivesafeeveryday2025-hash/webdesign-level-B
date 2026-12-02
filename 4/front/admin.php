<?php
$a = rand(10, 99);
$b = rand(10, 99);
$_SESSION['ans'] = $a + $b;
?>
<h2 class="ct">管理員登入</h2>
<table class="all" style="width:75%; margin:auto;">
    <tr><td class="tt ct" width="30%">帳號</td><td class="pp"><input type="text" id="acc"></td></tr>
    <tr><td class="tt ct">密碼</td><td class="pp"><input type="password" id="pw"></td></tr>
    <tr><td class="tt ct">驗證碼</td><td class="pp"><?= $a ?> + <?= $b ?> = <input type="text" id="ans" style="width:80px;"></td></tr>
</table>
<div class="ct" style="margin-top:12px;">
    <button onclick="login('admin')">確認</button>
    <button onclick="lo('index.php')">返回</button>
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
            location.href = 'back.php';
        } else {
            alert('帳號或密碼錯誤');
            location.reload();
        }
    });
}
</script>
