<?php
require_once __DIR__ . '/auth-check.php';
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    redirect('/pemilih/dashboard.php');
}
