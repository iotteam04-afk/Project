<?php
session_start();
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    unset($_SESSION['user_id'], $_SESSION['username']);
}
header('Location: home.php');
exit;