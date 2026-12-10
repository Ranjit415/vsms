<?php
if(session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';

function esc($value){
    global $conn;
    return mysqli_real_escape_string($conn, trim($value));
}

function require_user(){
    if(!isset($_SESSION['user'])){
        header('Location: login.php');
        exit;
    }
}

function require_admin(){
    if(!isset($_SESSION['admin'])){
        header('Location: login.php');
        exit;
    }
}

function current_user(){
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}

function current_user_name(){
    return isset($_SESSION['user_name']) ? $_SESSION['user_name'] : null;
}

function q($sql){
    global $conn;
    return mysqli_query($conn, $sql);
}

function flash_set($key, $msg){
    $_SESSION['flash'][$key] = $msg;
}

function flash_get($key){
    if(isset($_SESSION['flash'][$key])){
        $m = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $m;
    }
    return null;
}

?>
