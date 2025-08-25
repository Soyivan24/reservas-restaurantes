<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: html/login.html"); 
    exit;
}
?>
