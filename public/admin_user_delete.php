<?php
declare(strict_types=1);

require_once __DIR__ . '/../components/auth.php';
require_once __DIR__ . '/../components/pdo.php';

require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    set_flash('error', 'Invalid user ID.');
    redirect('admin_users.php');
}

if ((int) $id === (int) $_SESSION['user_id']) {
    set_flash('error', 'You cannot delete your own account while logged in.');
    redirect('admin_users.php');
}

$stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
$stmt->execute(['id' => $id]);

set_flash('success', $stmt->rowCount() > 0 ? 'User deleted successfully.' : 'User not found.');
redirect('admin_users.php');

