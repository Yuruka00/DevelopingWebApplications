<?php
require_once ("connect.php");
require_once ("is-admin-check.php");

// Запись новой картинки в отдельную переменную
$img = $_FILES['user_img'];

// Запись старой картинки в отдельную переменную
$stmt = $mysql->prepare("SELECT img FROM articles WHERE id = ?");
$stmt->bind_param("i", $_GET['id']);
$stmt->execute();

$last_img = mysqli_fetch_assoc($stmt->get_result());

$name = $last_img['img'];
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

    $name = 'images/articles/' . rand(0, 10000) . $img['name'];

    copy($img['tmp_name'], '../' . $name);


    $stmt = $mysql->prepare("SELECT img FROM articles WHERE id = ?");
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();

    $last_img = mysqli_fetch_assoc($stmt->get_result());

    unlink('../' . $last_img['img']);
}

$date = date("Y-m-d", strtotime($_POST['date']));
$stmt = $mysql->prepare("UPDATE `articles` SET `category` = ?, `short_description` = ?, `description` = ?, `date` = ?, `views` = ?, `img` = ? WHERE `articles`.`id` = ?");
$stmt->bind_param("ssssisi", $_POST['category'], $_POST['short_desc'], $_POST['desc'], $date, $_POST['views'], $name, $_GET['id']);
$stmt->execute();


header('Location: ../article.php?id=' . $_GET['id']);



