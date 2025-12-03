<?php
require_once("connect.php");
require_once ("is-admin-check.php");

$a_id = $_GET['id'];

$stmt = $mysql->prepare("DELETE FROM articles WHERE `articles`.`id` = ?");
$stmt->bind_param("i", $a_id);
$stmt->execute();
header("Location: ../index.php");