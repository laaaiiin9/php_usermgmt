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

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
$stmt->execute(['id' => $id]);
$user = $stmt->fetch();

if (!$user) {
    set_flash('error', 'User not found.');
    redirect('admin_users.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'username' => trim($_POST['username'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'role' => trim($_POST['role'] ?? ''),
        'firstname' => trim($_POST['firstname'] ?? ''),
        'lastname' => trim($_POST['lastname'] ?? ''),
        'gender' => trim($_POST['gender'] ?? ''),
        'nationality' => trim($_POST['nationality'] ?? ''),
        'contact_number' => trim($_POST['contact_number'] ?? ''),
    ];
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($form['username'] === '') { $errors[] = 'Username is required.'; }
    if ($form['email'] === '' || !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) { $errors[] = 'Valid email is required.'; }
    if (!in_array($form['role'], ['admin', 'user'], true)) { $errors[] = 'Invalid role selected.'; }
    if ($form['firstname'] === '') { $errors[] = 'First name is required.'; }
    if ($form['lastname'] === '') { $errors[] = 'Last name is required.'; }
    if (!in_array($form['gender'], ['male', 'female', 'other'], true)) { $errors[] = 'Invalid gender selected.'; }
    if ($newPassword !== '' || $confirmPassword !== '') {
        if (strlen($newPassword) < 6) { $errors[] = 'New password must be at least 6 characters.'; }
        if ($newPassword !== $confirmPassword) { $errors[] = 'New password and confirmation do not match.'; }
    }

    if (!$errors) {
        try {
            if ($newPassword !== '') {
                $sql = 'UPDATE users SET username=:username,email=:email,role=:role,firstname=:firstname,lastname=:lastname,gender=:gender,nationality=:nationality,contact_number=:contact_number,password_hash=:password_hash WHERE id=:id';
                $params = [
                    'username' => $form['username'],
                    'email' => $form['email'],
                    'role' => $form['role'],
                    'firstname' => $form['firstname'],
                    'lastname' => $form['lastname'],
                    'gender' => $form['gender'],
                    'nationality' => $form['nationality'] !== '' ? $form['nationality'] : null,
                    'contact_number' => $form['contact_number'] !== '' ? $form['contact_number'] : null,
                    'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
                    'id' => $id,
                ];
            } else {
                $sql = 'UPDATE users SET username=:username,email=:email,role=:role,firstname=:firstname,lastname=:lastname,gender=:gender,nationality=:nationality,contact_number=:contact_number WHERE id=:id';
                $params = [
                    'username' => $form['username'],
                    'email' => $form['email'],
                    'role' => $form['role'],
                    'firstname' => $form['firstname'],
                    'lastname' => $form['lastname'],
                    'gender' => $form['gender'],
                    'nationality' => $form['nationality'] !== '' ? $form['nationality'] : null,
                    'contact_number' => $form['contact_number'] !== '' ? $form['contact_number'] : null,
                    'id' => $id,
                ];
            }

            $pdo->prepare($sql)->execute($params);

            if ((int) $_SESSION['user_id'] === (int) $id) {
                $_SESSION['role'] = $form['role'];
                refresh_session_name($form['firstname'], $form['lastname']);
            }

            set_flash('success', $newPassword !== '' ? 'User updated and password reset.' : 'User updated successfully.');
            redirect('admin_users.php');
        } catch (PDOException $e) {
            $errors[] = 'Failed to update user. Username or email may already exist.';
        }
    }

    if ($errors) {
        $user = array_merge($user, $form);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h1 class="h3 mb-0">Edit User #<?= e((string) $user['id']) ?></h1>
                            <a class="btn btn-outline-secondary btn-sm" href="admin_users.php">Back to users</a>
                        </div>
    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form method="post">
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Username</label><input class="form-control" type="text" name="username" value="<?= e($user['username']) ?>" required></div>
            <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="<?= e($user['email']) ?>" required></div>
        </div>
        <div class="row g-3 mt-1">
            <div class="col-md-6"><label class="form-label">First Name</label><input class="form-control" type="text" name="firstname" value="<?= e($user['firstname']) ?>" required></div>
            <div class="col-md-6"><label class="form-label">Last Name</label><input class="form-control" type="text" name="lastname" value="<?= e($user['lastname']) ?>" required></div>
        </div>
        <div class="row g-3 mt-1">
            <div class="col-md-6">
                <label class="form-label">Role</label>
                <select class="form-select" name="role">
                    <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>user</option>
                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Gender</label>
                <select class="form-select" name="gender">
                    <option value="male" <?= $user['gender'] === 'male' ? 'selected' : '' ?>>male</option>
                    <option value="female" <?= $user['gender'] === 'female' ? 'selected' : '' ?>>female</option>
                    <option value="other" <?= $user['gender'] === 'other' ? 'selected' : '' ?>>other</option>
                </select>
            </div>
        </div>
        <div class="row g-3 mt-1">
            <div class="col-md-6"><label class="form-label">Nationality</label><input class="form-control" type="text" name="nationality" value="<?= e($user['nationality']) ?>"></div>
            <div class="col-md-6"><label class="form-label">Contact Number</label><input class="form-control" type="text" name="contact_number" value="<?= e($user['contact_number']) ?>"></div>
        </div>
        <hr class="my-4">
        <h3 class="h5">Reset Password (Optional)</h3>
        <p class="text-muted">Leave blank to keep current password.</p>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">New Password</label><input class="form-control" type="password" name="new_password"></div>
            <div class="col-md-6"><label class="form-label">Confirm New Password</label><input class="form-control" type="password" name="confirm_password"></div>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Save Changes</button>
    </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
