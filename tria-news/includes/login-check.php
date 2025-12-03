<?php
require_once("connect.php");

$login = filter_var(trim($_POST['login']), FILTER_SANITIZE_STRING);
$pass = filter_var(trim($_POST['pass']), FILTER_SANITIZE_STRING);


$pass = md5($pass);


$stmt = $mysql->prepare("SELECT id, login, password, usr_type FROM users WHERE login=? AND password=?"); // Подготовленный запрос 
$stmt->bind_param("ss", $login, $pass);
$stmt->execute();
$check_user = $stmt->get_result();


if ($check_user->num_rows == 0) {
    $_SESSION['msg'] = 'Неверный логин или пароль';
    $_SESSION['msg_color'] = 'text-danger';
    header('Location: ../login.php');
    exit();
}

$user = mysqli_fetch_assoc($check_user);
$_SESSION = [
    "id" => $user["id"],
    "login" => $user["login"],
    "usr_type" => $user["usr_type"],
];
header('Location: ../index.php');
exit();