<?php
if (empty($_SESSION['user_id'])) {
    redirect('/auth/login.php');
}
