<?php
include_once "../base.php";
$optId = (int)($_POST['opt'] ?? 0);
$opt = $Que->find($optId);
if ($opt) {
    $opt['count']++;
    $Que->save($opt);
    $subj = $Que->find($opt['subject_id']);
    if ($subj) {
        $subj['count']++;
        $Que->save($subj);
    }
    to("../index.php?do=que&mode=result&id=" . $opt['subject_id']);
}
to("../index.php?do=que");
?>
