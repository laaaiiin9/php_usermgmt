<?php
declare(strict_types=1);

require_once __DIR__ . '/../components/auth.php';
require_once __DIR__ . '/../components/pdo.php';

require_admin();

$flash = get_flash();
$users = $pdo->query(
    'SELECT id, username, email, role, firstname, lastname, gender, nationality, contact_number, created_at
     FROM users
     ORDER BY id ASC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container-fluid py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h1 class="h3 mb-1">Admin User Management</h1>
                <div class="text-muted">Logged in as <?= e($_SESSION['firstname'] . ' ' . $_SESSION['lastname']) ?> (admin)</div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-primary btn-sm" href="admin_user_create.php">Add User</a>
                <a class="btn btn-outline-secondary btn-sm" href="profile.php">My Profile</a>
                <a class="btn btn-outline-secondary btn-sm" href="change_password.php">Change My Password</a>
                <a class="btn btn-outline-danger btn-sm" href="logout.php">Logout</a>
            </div>
        </div>

    <?php if ($flash): ?>
        <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-danger' ?>">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-sm mb-0 align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Gender</th>
                <th>Nationality</th>
                <th>Contact Number</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= e((string) $user['id']) ?></td>
                    <td><?= e($user['username']) ?></td>
                    <td><?= e($user['email']) ?></td>
                    <td><?= e($user['role']) ?></td>
                    <td><?= e($user['firstname']) ?></td>
                    <td><?= e($user['lastname']) ?></td>
                    <td><?= e($user['gender']) ?></td>
                    <td><?= e($user['nationality']) ?></td>
                    <td><?= e($user['contact_number']) ?></td>
                    <td><?= e($user['created_at']) ?></td>
                    <td>
                        <a class="btn btn-outline-primary btn-sm" href="admin_user_edit.php?id=<?= e((string) $user['id']) ?>">Edit</a>
                        <a class="btn btn-outline-danger btn-sm" href="admin_user_delete.php?id=<?= e((string) $user['id']) ?>" onclick="return confirm('Delete this user?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>
</body>
</html>
