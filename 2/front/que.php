<?php
$mode = $_GET['mode'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);
?>
<?php if ($mode === 'list'): ?>
<fieldset>
    <legend>目前位置：首頁 &gt; 問卷調查</legend>
    <table class="list-table">
        <tr>
            <th width="10%">編號</th>
            <th width="50%">問卷題目</th>
            <th width="15%">投票總數</th>
            <th width="12%">結果</th>
            <th width="13%">狀態</th>
        </tr>
        <?php foreach ($Que->all(['subject_id' => 0]) as $idx => $q): ?>
            <tr>
                <td class="ct"><?= $idx + 1 ?>.</td>
                <td><?= htmlspecialchars($q['text']) ?></td>
                <td class="ct"><?= $q['count'] ?></td>
                <td class="ct"><a href="?do=que&mode=result&id=<?= $q['id'] ?>">結果</a></td>
                <td class="ct">
                    <?php if (isset($_SESSION['user'])): ?>
                        <a href="?do=que&mode=vote&id=<?= $q['id'] ?>">參與投票</a>
                    <?php else: ?>
                        請先登入
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</fieldset>
<?php elseif ($mode === 'vote' && $id > 0):
    $subject = $Que->find($id);
    $options = $Que->all(['subject_id' => $id]);
?>
<fieldset>
    <legend>目前位置：首頁 &gt; 問卷調查 &gt; <?= htmlspecialchars($subject['text'] ?? '') ?></legend>
    <h3><?= htmlspecialchars($subject['text'] ?? '') ?></h3>
    <form action="./api/vote.php" method="post">
        <?php foreach ($options as $opt): ?>
            <p><label><input type="radio" name="opt" value="<?= $opt['id'] ?>" required> <?= htmlspecialchars($opt['text']) ?></label></p>
        <?php endforeach; ?>
        <div class="ct">
            <input type="submit" value="我要投票">
        </div>
    </form>
</fieldset>
<?php elseif ($mode === 'result' && $id > 0):
    $subject = $Que->find($id);
    $options = $Que->all(['subject_id' => $id]);
    $total = max(1, (int)($subject['count'] ?? 0));
?>
<fieldset>
    <legend>目前位置：首頁 &gt; 問卷調查 &gt; <?= htmlspecialchars($subject['text'] ?? '') ?></legend>
    <h3><?= htmlspecialchars($subject['text'] ?? '') ?></h3>
    <table style="width:100%;">
        <?php foreach ($options as $idx => $opt):
            $rate = round(($opt['count'] / $total) * 100);
        ?>
            <tr>
                <td width="45%"><?= $idx + 1 ?>. <?= htmlspecialchars($opt['text']) ?></td>
                <td width="40%">
                    <div style="display:inline-block; height:20px; background:#888; width:<?= $rate ?>%;"></div>
                </td>
                <td width="15%"><?= $opt['count'] ?>票 (<?= $rate ?>%)</td>
            </tr>
        <?php endforeach; ?>
    </table>
    <div class="ct" style="margin-top:15px;">
        <button onclick="lo('?do=que')">返回</button>
    </div>
</fieldset>
<?php endif; ?>
