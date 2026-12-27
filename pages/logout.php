<?php
require __DIR__ . '/../includes/bootstrap.php';
require_shop();
if (posted()) {
    $_SESSION = [];
    session_regenerate_id(true);
    flash('You are signed out.');
}
redirect('homepage.php');
