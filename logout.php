<?php 
session_start();
if(isset($_SESSION['login'])){
    session_destroy(); // delete SEMUA variable data user tersebut
    header('Location: login.php');
    exit;
}

?>