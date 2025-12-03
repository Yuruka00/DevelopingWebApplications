<?php
require_once ("connect.php");
require_once ("is-admin-check.php");

// Запись новой картинки в отдельную переменную
$img = $_FILES['user_img'];
$name = null;
// Случай, когда загружена картинка (её имя не пусто)
if ($img['name'] != '') {
    // Случай, когда размер картинки больше ~10 Мб
    if ($img['size'] > 10000000) {
        $_SESSION['msg'] = 'Слишком большой размер файла';
        $_SESSION['msg_color'] = 'text-danger';
        header('Location: ../redact-news.php?id=' . $_GET['id']);
        exit();
    }

    // Разделение файла по точкам и запись в массив
    $getMime = explode('.', $img['name']);

    // Запись части с расширением файла в отдельную переменную
    $ext = end($getMime);
    $types = array('jpg', 'png', 'gif', 'bmp', 'jpeg');
    // Проверка на соответствие расширения допустимым значениям
    if (!in_array($ext, $types)) {
        $_SESSION['msg'] = 'Недопустимый тип картинки';
        $_SESSION['msg_color'] = 'text-danger';
        header('Location: ../redact-news.php?id=' . $_GET['id']);
        exit();
    }

    $name = 'images/articles/' . rand(0, 100000) . $img['name'];

    copy($img['tmp_name'], '../' . $name);
}

$date = date("Y-m-d", strtotime($_POST['date']));
$stmt = $mysql->prepare("INSERT INTO articles (category, short_description, description, date, views, img) VALUES(?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssis", $_POST['category'], $_POST['short_desc'], $_POST['desc'], $date, $_POST['views'], $name);
$stmt->execute();

$_SESSION['msg'] = 'Новость успешно добавлена';
$_SESSION['msg_color'] = 'text-success';
header('Location: ../add-news.php');



