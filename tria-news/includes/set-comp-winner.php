<?php
require_once ('connect.php');
require_once ('is-admin-check.php');



$cid = $_GET['cid'];
$pid = $_GET['pid'];
if(isset($_GET['set']))
{
    $pid = 0;
}
$stmt = $mysql->prepare('UPDATE competition_categories SET winner_id = ? WHERE id = ?');
$stmt->bind_param('ii', $pid, $cid);
$stmt->execute();

header('Location: '.$_SERVER['HTTP_REFERER']);