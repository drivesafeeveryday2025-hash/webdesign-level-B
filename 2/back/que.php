<fieldset>
    <legend>新增問卷</legend>
    <form action="./api/add_que.php" method="post">
        <div style="margin-bottom:8px;">
            <label class="clo">問卷名稱</label>
            <input type="text" name="subject" style="width:65%;" required>
        </div>
        <div id="options">
            <div style="margin-bottom:6px;">
                選項 <input type="text" name="option[]" style="width:55%;" required>
                <button type="button" onclick="moreOpt()">更多</button>
            </div>
        </div>
        <div style="margin-top:12px;">
            <input type="submit" value="新增">
            <input type="reset" value="清空">
        </div>
    </form>
</fieldset>
<script>
function moreOpt() {
    const div = document.createElement('div');
    div.style.marginBottom = '6px';
    div.innerHTML = '選項 <input type="text" name="option[]" style="width:55%;">';
    document.getElementById('options').appendChild(div);
}
</script>
