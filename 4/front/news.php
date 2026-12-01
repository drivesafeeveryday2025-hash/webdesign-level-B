<h2 class="ct">最新消息</h2>
<p class="ct" style="color:red;">*點擊標題觀看詳細資訊</p>
<div id="newsList">
    <table class="all">
        <tr class="tt ct"><td>標題</td></tr>
        <tr class="pp"><td style="cursor:pointer;" onclick="showNews(0)">年終特賣會開跑了</td></tr>
        <tr class="pp"><td style="cursor:pointer;" onclick="showNews(1)">情人節特惠活動</td></tr>
    </table>
</div>

<div id="newsDetail" style="display:none;">
    <table class="all">
        <tr><td class="tt ct" width="20%">標題</td><td class="pp" id="nTitle"></td></tr>
        <tr><td class="tt ct">內容</td><td class="pp" id="nBody"></td></tr>
    </table>
    <div class="ct" style="margin-top:10px;">
        <button onclick="document.getElementById('newsDetail').style.display='none';document.getElementById('newsList').style.display='block';">返回</button>
    </div>
</div>
<script>
const newsItems = [
    { title: '年終特賣會開跑了', body: '即日期至本月底全館商品皆有優惠折扣，滿2000免運費，歡迎選購！' },
    { title: '情人節特惠活動', body: '情侶對錶與精選皮件享85折優惠，數量有限售完為止！' }
];
function showNews(i) {
    document.getElementById('nTitle').textContent = newsItems[i].title;
    document.getElementById('nBody').textContent = newsItems[i].body;
    document.getElementById('newsList').style.display = 'none';
    document.getElementById('newsDetail').style.display = 'block';
}
</script>
