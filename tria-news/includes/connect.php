<?php
session_start();
//phpinfo();
$mysql = mysqli_connect("localhost", "root", "", "tria-news-db");
if (!$mysql) {
    die ("" . mysqli_connect_error());
}