<?php
require_once ('connect.php');
require_once ('is-admin-check.php');

$date = $_POST['date']; // Дата завершения фотоконкурса
$max_people = $_POST['max_people']; // Максимальное количество участников
$name = $_POST['name']; // Название фотоконкурса
$description = $_POST['description'];
$img = $_FILES['img'];




if(  $date == '' || strtotime($date) <= strtotime(date("d.m.Y")))
{


    $_SESSION['add_comp']['msg'] = 'Некорректная дата окончания фотоконкурса';
    $_SESSION['add_comp']['msg_color'] = 'text-danger';
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}
if($max_people <=0)
{
    $_SESSION['add_comp']['msg'] = 'Некорректное количество участников';
    $_SESSION['add_comp']['msg_color'] = 'text-danger';
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}
if(strlen($name) < 5)
{
    $_SESSION['add_comp']['msg'] = 'Слишком короткое название фотоконкурса';
    $_SESSION['add_comp']['msg_color'] = 'text-danger';
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}


if ($img['size'] == 0) // Картинка не загружена
{
    $_SESSION['add_comp']['msg'] = 'Загрузите картинку';
    $_SESSION['add_comp']['msg_color'] = 'text-danger';
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
} else if ($img['size'] > 8 * 1024 * 1024 * 10) {
    $_SESSION['add_comp']['msg'] = 'Слишком большой размер картинки';
    $_SESSION['add_comp']['msg_color'] = 'text-danger';
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}
$img_type = $img['type'];
$types = array('image/png', 'image/jpeg', 'image/jpg');
if (!in_array($img_type, $types)) {
    $_SESSION['add_comp']['msg'] = 'Недопустимый тип картинки';
    $_SESSION['add_comp']['msg_color'] = 'text-danger';
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}

$img_name = 'images/photo-comp-categories/' . time() . $img['name'];

$date = date('Y-m-d', strtotime($date));

$stmt = $mysql->prepare('INSERT INTO competition_categories (title, description , img, ex_date, max_people) VALUES(?, ?, ?, ?, ?)');
$stmt->bind_param('ssssi', $name, $description, $img_name, $date, $max_people);
$stmt->execute();

copy($img['tmp_name'], '../'.$img_name);

$_SESSION['add_comp']['msg'] = 'Фотоконкурс успешно добавлен';
$_SESSION['add_comp']['msg_color'] = 'text-success';
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit();
