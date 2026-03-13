<?php
session_start();

function redirectPage($url){
    header("Location: $url");
    exit();
}

function checkLogin(){
    if(!isset($_SESSION['user'])){
        header("Location: login.php");
        exit();
    }
}

function validatePositiveNumber($num){
    return is_numeric($num) && $num > 0;
}

?>