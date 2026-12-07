<?php
require_once __DIR__ . '/../config/koneksi.php';

unset(
    $_SESSION['admin_id'],
    $_SESSION['admin_name'],
    $_SESSION['admin_login_token'],
    $_SESSION['admin_password_token']
);
session_regenerate_id(true);

header('Location: login.php');
exit;