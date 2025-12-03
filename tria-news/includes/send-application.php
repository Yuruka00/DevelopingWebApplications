<?php
require_once ('connect.php');

$category_id = $_GET['cid'];
$imgs = $_FILES['imgs'];
$comment = $_POST['comment'];
$accepted = '0';
$imgs_str = '';


$types = array("image/jpeg", "image/jpg", "image/png");

if (count($imgs['name']) < 2) {
    $_SESSION['msg'] = 'Загрузите хотя бы две картинки';
    $_SESSION['msg-color'] = 'text-danger';
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
} elseif (count($imgs['name']) > 3) {
    $_SESSION['msg'] = 'Максимальное количество картинок - 3';
    $_SESSION['msg-color'] = 'text-danger';
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}

foreach ($imgs['type'] as $type) {
    if (!in_array($type, $types)) {
        $_SESSION['msg'] = 'Неверный тип файла. Допустимые типы: jpeg/jpg, png';
        $_SESSION['msg-color'] = 'text-danger';
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}

if (strlen($comment) < 5) {
    $_SESSION['msg'] = 'Напишите комментарий побольше! Это повысит ваши шансы быть замеченным';
    $_SESSION['msg-color'] = 'text-warning';
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}
for ($i = 0; $i < count($imgs['name']); $i++) {
    $img_name = 'images/participants/' . time() . $imgs['name'][$i];
    $imgs_str = $imgs_str . $img_name . ' ';
    copy($imgs['tmp_name'][$i], '../' . $img_name);

}

$stmt = $mysql->prepare('INSERT INTO competitors (category, author_id, imgs, comment, accepted) VALUES(?, ?, ?, ?, ?)');
$stmt->bind_param('iissi', $category_id, $_SESSION['id'], $imgs_str, $comment, $accepted);
$stmt->execute();

$_SESSION['msg'] = 'Заявка успешно отправлена';
$_SESSION['msg-color'] = 'text-success';
header("Location: ../photo-competition.php?id=".$category_id);
exit();