<div>
    <div>
        <span class="tag active" onclick="showTab(0, this)">健康新知</span>
        <span class="tag" onclick="showTab(1, this)">菸害防制</span>
        <span class="tag" onclick="showTab(2, this)">癌症防治</span>
        <span class="tag" onclick="showTab(3, this)">慢性病防治</span>
    </div>
    <div class="tab-content" id="tabBox">
        <div class="tab-pane">
            <h3>缺乏運動已成為全球死亡的第四大危險因子</h3>
            <p>世界衛生組織指出，身體活動不足已成為影響全球死亡率的第四大危險因子。建議成年人每週至少累積150分鐘的中等強度身體活動，有助維持心肺功能與健康體位。</p>
        </div>
        <div class="tab-pane" style="display:none;">
            <h3>拒菸、戒菸，擁抱清新健康生活</h3>
            <p>吸菸不僅傷害呼吸系統，更大幅提高心血管疾病與多種癌症風險。善用免費戒菸專線與醫療院所戒菸門診，讓專業團隊陪您成功戒菸。</p>
        </div>
        <div class="tab-pane" style="display:none;">
            <h3>定期四癌篩檢，守護生命防線</h3>
            <p>政府提供大腸癌、口腔癌、乳癌及子宮頸癌免費篩檢服務，定期篩檢能早期發現癌前病變或早期癌症，大幅提升治癒率。</p>
        </div>
        <div class="tab-pane" style="display:none;">
            <h3>三高控制好，慢性病不來找</h3>
            <p>維持健康體重、落實低油低鹽高纖飲食、規律監測血壓與血糖，並配合醫師指示定期追蹤，能有效降低慢性病併發症發生率。</p>
        </div>
    </div>
</div>
<script>
function showTab(idx, btn) {
    document.querySelectorAll('.tag').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.tab-pane').forEach((pane, i) => {
        pane.style.display = (i === idx) ? 'block' : 'none';
    });
}
</script>
