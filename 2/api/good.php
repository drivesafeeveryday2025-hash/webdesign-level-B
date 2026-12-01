<?php
include_once "../base.php";
if (!isset($_SESSION['user'])) exit;

$newsId = (int)($_POST['news'] ?? 0);
$news = $News->find($newsId);
if (!$news) exit;

$cond = ['news' => $newsId, 'user' => $_SESSION['user']];
if ($Log->count($cond) > 0) {
    $Log->del($cond);
    $news['good'] = max(0, $news['good'] - 1);
} else {
    $Log->save($cond);
    $news['good']++;
}
$News->save($news);
?>
