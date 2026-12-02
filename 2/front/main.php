<?php
$tabs = [
    1 => '健康新知',
    2 => '菸害防治',
    3 => '癌症防治',
    4 => '慢性病防治',
];
?>
<div>
    <div>
        <?php foreach ($tabs as $idx => $label): ?>
            <span class="tag <?= $idx === 1 ? 'active' : '' ?>" onclick="showTab(<?= $idx - 1 ?>, this)"><?= $label ?></span>
        <?php endforeach; ?>
    </div>
    <div class="tab-content" id="tabBox">
        <?php foreach ($tabs as $idx => $label):
            $article = $News->find(['type' => $idx, 'sh' => 1]);
        ?>
            <div class="tab-pane" style="<?= $idx === 1 ? '' : 'display:none;' ?>">
                <h2><?= $label ?></h2>
                <h3><?= htmlspecialchars($article['title'] ?? '') ?></h3>
                <div style="line-height:1.7; max-height:320px; overflow-y:auto;">
                    <?= nl2br(htmlspecialchars($article['text'] ?? '')) ?>
                </div>
            </div>
        <?php endforeach; ?>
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
