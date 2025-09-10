<?php
session_start();

function login($user)
{
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];
}

function logout()
{
    session_destroy();
}

function require_login()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit;
    }
}
