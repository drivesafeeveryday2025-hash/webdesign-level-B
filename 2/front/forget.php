<fieldset>
    <legend>忘記密碼</legend>
    <p>請輸入信箱以查詢密碼</p>
    <p><input type="text" id="email" style="width:260px;"></p>
    <p id="result"></p>
    <p><button onclick="findPw()">尋找</button></p>
</fieldset>
<script>
function findPw() {
    const email = document.getElementById('email').value.trim();
    fetch('./api/forget.php', {
        method: 'POST',
        body: new URLSearchParams({ email })
    }).then(r => r.text()).then(res => {
        document.getElementById('result').textContent = res;
    });
}
</script>
