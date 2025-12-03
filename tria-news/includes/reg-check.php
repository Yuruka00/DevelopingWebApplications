<?php
session_start();
require_once("connect.php");

$login = filter_var(trim($_POST['login']), FILTER_SANITIZE_STRING);
$pass = filter_var(trim($_POST['pass']), FILTER_SANITIZE_STRING);
$pass2 = filter_var(trim($_POST['conf-pass']), FILTER_SANITIZE_STRING);


$stmt = $mysql->prepare("SELECT login FROM users WHERE login=?");
$stmt->bind_param("s", $login);
$stmt->execute();
$login_copies = $stmt->get_result();

if($login_copies->num_rows !=0){
    $_SESSION['msg'] = 'Этот логин уже занят';
    header('Location: ../register.php');
    exit();
} else if (mb_strlen($login) < 5 || mb_strlen($pass) > 15) {
    $_SESSION['msg'] = 'Логин должен содержать от 5 до 15 символов';
    header('Location: ../register.php');
    exit();
} else if (mb_strlen($pass) < 5 || mb_strlen($pass2) > 32) {
    $_SESSION['msg'] = 'Пароль должен содержать от 5 до 32 символов';
    header('Location: ../register.php');
    exit();
} else if ($pass != $pass2) {
    $_SESSION['msg'] = 'Пароли не совпадают';
    header('Location: ../register.php');
    exit();
}

$pass = md5($pass);

$stmt = $mysql->prepare("INSERT INTO `users` (`login`, `password`) VALUES(?, ?)");
$stmt->bind_param("ss", $login, $pass);
$stmt->execute();


$_SESSION['msg'] = 'Вы успешно зарегестрировались';
$_SESSION['msg_color'] = 'text-success';
header('Location: ../login.php');
?>