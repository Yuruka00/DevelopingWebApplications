<?php
require_once ('../includes/connect.php');
require_once ('../includes/is-admin-check.php');

$cid = $_GET['cid'];

// Выборка категории для удаления фото //
$stmt = $mysql->prepare('SELECT * FROM competition_categories WHERE id = ?');
$stmt->bind_param('i', $cid);
$stmt->execute();
$category = mysqli_fetch_assoc($stmt->get_result());
unlink('../'.$category['img']);
// ----------------------------------- //

// Выборка участников данной категории для удаления их фото //
$stmt = $mysql->prepare('SELECT * FROM competitors WHERE category = ?');
$stmt->bind_param('i', $cid);
$stmt->execute();
$competitors = $stmt->get_result();
foreach($competitors as $competitor)
{
    $imgs = explode(' ',$competitor['imgs']);
    foreach($imgs as $img)
    {
        unlink('../'.$img);
    }
}
// ----------------------------------------------------- //

$stmt = $mysql->prepare('DELETE FROM competition_categories WHERE id = ?');
$stmt->bind_param('i', $cid);
$stmt->execute();

header('Location: ../index.php');