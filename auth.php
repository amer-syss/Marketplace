<?php
session_start();

function current_user(){
    return $_SESSION['user'] ?? null;
}

function require_login(){
    if(!isset($_SESSION['user'])){
        header("location:login.php");
        exit();
    }
}
?>