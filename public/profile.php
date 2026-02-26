<?php
declare(strict_types=1);

require_once __DIR__ . '/../components/auth.php';
require_once __DIR__ . '/../components/pdo.php';

require_login();

$errors = [];
$success = '';
$userId = (int) $_SESSION['user_id'];

$stmt = $pdo->prepare(
    'SELECT id, username, email, role, firstname, lastname, gender, nationality, contact_number, created_at
     FROM users
     WHERE id = :id
     LIMIT 1'
);
$stmt->execute(['id' => $userId]);
$user = $stmt->fetch();

if (!$user) {
    $_SESSION = [];
    session_destroy();
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'firstname' => trim($_POST['firstname'] ?? ''),
        'lastname' => trim($_POST['lastname'] ?? ''),
        'gender' => trim($_POST['gender'] ?? ''),
        'nationality' => trim($_POST['nationality'] ?? ''),
        'contact_number' => trim($_POST['contact_number'] ?? ''),
    ];

    if ($form['firstname'] === '') { $errors[] = 'First name is required.'; }
    if ($form['lastname'] === '') { $errors[] = 'Last name is required.'; }
    if (!in_array($form['gender'], ['male', 'female', 'other'], true)) { $errors[] = 'Invalid gender selected.'; }

    if (!$errors) {
        $update = $pdo->prepare(
            'UPDATE users
             SET firstname = :firstname,
                 lastname = :lastname,
                 gender = :gender,
                 nationality = :nationality,
                 contact_number = :contact_number
             WHERE id = :id'
        );
        $update->execute([
            'firstname' => $form['firstname'],
            'lastname' => $form['lastname'],
            'gender' => $form['gender'],
            'nationality' => $form['nationality'] !== '' ? $form['nationality'] : null,
            'contact_number' => $form['contact_number'] !== '' ? $form['contact_number'] : null,
            'id' => $userId,
        ]);

        $user = array_merge($user, $form);
        refresh_session_name($form['firstname'], $form['lastname']);
        $success = 'Profile updated successfully.';
    } else {
        $user = array_merge($user, $form);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
    <div class="row justify-content-center">
    <div class="col-lg-9">
    <div class="card shadow-sm">
    <div class="card-body p-4">
    <h1 class="h3 mb-2">My Profile</h1>
    <p class="text-muted">
        <?= e($_SESSION['firstname'] . ' ' . $_SESSION['lastname']) ?> (<?= e($_SESSION['role']) ?>)
        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
            | <a href="admin_users.php">Admin Users</a>
        <?php endif; ?>
        | <a href="change_password.php">Change Password</a>
        | <a href="logout.php">Logout</a>
    </p>

    <?php if ($success !== ''): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Username (read-only)</label><input class="form-control bg-body-secondary" type="text" value="<?= e($user['username']) ?>" readonly></div>
            <div class="col-md-6"><label class="form-label">Email (read-only)</label><input class="form-control bg-body-secondary" type="text" value="<?= e($user['email']) ?>" readonly></div>
        </div>
        <div class="row g-3 mt-1">
            <div class="col-md-6"><label class="form-label">Role (read-only)</label><input class="form-control bg-body-secondary" type="text" value="<?= e($user['role']) ?>" readonly></div>
            <div class="col-md-6"><label class="form-label">Created At (read-only)</label><input class="form-control bg-body-secondary" type="text" value="<?= e($user['created_at']) ?>" readonly></div>
        </div>
        <div class="row g-3 mt-1">
            <div class="col-md-6"><label class="form-label">First Name</label><input class="form-control" type="text" name="firstname" value="<?= e($user['firstname']) ?>" required></div>
            <div class="col-md-6"><label class="form-label">Last Name</label><input class="form-control" type="text" name="lastname" value="<?= e($user['lastname']) ?>" required></div>
        </div>
        <div class="row g-3 mt-1">
            <div class="col-md-6">
                <label class="form-label">Gender</label>
                <select class="form-select" name="gender">
                    <option value="male" <?= $user['gender'] === 'male' ? 'selected' : '' ?>>male</option>
                    <option value="female" <?= $user['gender'] === 'female' ? 'selected' : '' ?>>female</option>
                    <option value="other" <?= $user['gender'] === 'other' ? 'selected' : '' ?>>other</option>
                </select>
            </div>
            <div class="col-md-6"><label class="form-label">Contact Number</label><input class="form-control" type="text" name="contact_number" value="<?= e($user['contact_number']) ?>"></div>
        </div>
        <div class="mt-2">
            <label class="form-label">Nationality</label>
            <input class="form-control" type="text" name="nationality" value="<?= e($user['nationality']) ?>">
        </div>
        <button type="submit" class="btn btn-primary mt-3">Update Profile</button>
    </form>
    </div></div></div></div></div>
</body>
</html>
