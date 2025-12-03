<?php
if(!isset($_SESSION['usr_type'])){
    header('Location: index.php');
    exit();
}
else if($_SESSION['usr_type'] != 1){
    header('Location: index.php');
    exit();
}
?>