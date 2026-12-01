<?php
include_once "../base.php";
$subject = trim($_POST['subject'] ?? '');
if ($subject !== '') {
    $Que->save(['text' => $subject, 'subject_id' => 0, 'count' => 0]);
    $subj = $Que->find(['text' => $subject, 'subject_id' => 0]);
    if ($subj && !empty($_POST['option'])) {
        foreach ($_POST['option'] as $opt) {
            if (trim($opt) !== '') {
                $Que->save(['text' => trim($opt), 'subject_id' => $subj['id'], 'count' => 0]);
            }
        }
    }
}
to("../back.php?do=que");
?>
