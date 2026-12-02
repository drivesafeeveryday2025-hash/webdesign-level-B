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
    { title: '年終特賣會開跑了', body: '即日期至年底，凡會員購物滿仟送佰，買越多送越多~' },
    { title: '情人節特惠活動', body: '為了慶祝七夕情人節，將舉辦情人兩人到現場有七七折之特惠活動~' }
];
function showNews(i) {
    document.getElementById('nTitle').textContent = newsItems[i].title;
    document.getElementById('nBody').textContent = newsItems[i].body;
    document.getElementById('newsList').style.display = 'none';
    document.getElementById('newsDetail').style.display = 'block';
}
</script>
