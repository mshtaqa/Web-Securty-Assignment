<?php
    require 'config.php';
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../logg/login.html');
        exit();
    }
?>