<?php
require_once ('../../includes/connect.php');
require_once ('../../includes/is-admin-check.php');

$pid = $_GET['pid'];

$accepted = $_GET['acc'];
if($accepted == 1)
{
    $stmt = $mysql->prepare('UPDATE competitors SET accepted = ? WHERE id = ?');
    $stmt->bind_param('ii', $accepted, $pid);
}
else
{
    $stmt = $mysql->prepare('SELECT * FROM competitors WHERE id = ?');
    $stmt->bind_param('i', $pid);
    $stmt->execute();
    $competitors = mysqli_fetch_assoc($stmt->get_result());
    $imgs = explode(' ', $competitors['imgs']);
    foreach($imgs as $img)
    {
        unlink('../../'.$img);
    }



    $stmt = $mysql->prepare('DELETE FROM competitors WHERE id = ?');
    $stmt->bind_param('i', $pid);
}

$stmt->execute();

header('Location: '.$_SERVER['HTTP_REFERER']);