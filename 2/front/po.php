<div>
    <div>目前位置：首頁 &gt; 分類網誌 &gt; <span id="typeTitle">健康新知</span></div>
    <div style="display:flex; gap:12px; margin-top:10px;">
        <fieldset style="width:28%;">
            <legend>網誌分類</legend>
            <p><a href="javascript:void(0)" class="type-item" onclick="getList(1, '健康新知')">健康新知</a></p>
            <p><a href="javascript:void(0)" class="type-item" onclick="getList(2, '菸害防制')">菸害防制</a></p>
            <p><a href="javascript:void(0)" class="type-item" onclick="getList(3, '癌症防治')">癌症防治</a></p>
            <p><a href="javascript:void(0)" class="type-item" onclick="getList(4, '慢性病防治')">慢性病防治</a></p>
        </fieldset>
        <fieldset style="flex:1;">
            <legend>文章列表</legend>
            <div id="lists"></div>
            <div id="article"></div>
        </fieldset>
    </div>
</div>
<script>
function getList(type, name) {
    document.getElementById('typeTitle').textContent = name;
    fetch('./api/get_list.php?type=' + type)
        .then(res => res.text())
        .then(html => {
            document.getElementById('lists').innerHTML = html;
            document.getElementById('lists').style.display = 'block';
            document.getElementById('article').style.display = 'none';
        });
}
function getNews(id) {
    fetch('./api/get_news.php?id=' + id)
        .then(res => res.text())
        .then(html => {
            document.getElementById('article').innerHTML = html;
            document.getElementById('article').style.display = 'block';
            document.getElementById('lists').style.display = 'none';
        });
}
getList(1, '健康新知');
</script>
