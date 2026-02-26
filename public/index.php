<?php
declare(strict_types=1);

require_once __DIR__ . '/../components/auth.php';

if (is_logged_in()) {
    redirect_by_role();
}

redirect('login.php');

