<?php
declare(strict_types=1);

require_once __DIR__ . '/../components/auth.php';
require_once __DIR__ . '/../components/pdo.php';

require_admin();

$errors = [];
$form = [
    'username' => '',
    'email' => '',
    'role' => 'user',
    'firstname' => '',
    'lastname' => '',
    'gender' => 'other',
    'nationality' => '',
    'contact_number' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($form) as $key) {
        $form[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($form['username'] === '') { $errors[] = 'Username is required.'; }
    if ($form['email'] === '' || !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) { $errors[] = 'Valid email is required.'; }
    if (!in_array($form['role'], ['admin', 'user'], true)) { $errors[] = 'Invalid role selected.'; }
    if ($form['firstname'] === '') { $errors[] = 'First name is required.'; }
    if ($form['lastname'] === '') { $errors[] = 'Last name is required.'; }
    if (!in_array($form['gender'], ['male', 'female', 'other'], true)) { $errors[] = 'Invalid gender selected.'; }
    if ($password === '' || strlen($password) < 6) { $errors[] = 'Password must be at least 6 characters.'; }
    if ($password !== $confirmPassword) { $errors[] = 'Passwords do not match.'; }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, email, password_hash, role, firstname, lastname, gender, nationality, contact_number)
                 VALUES (:username, :email, :password_hash, :role, :firstname, :lastname, :gender, :nationality, :contact_number)'
            );
            $stmt->execute([
                'username' => $form['username'],
                'email' => $form['email'],
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'role' => $form['role'],
                'firstname' => $form['firstname'],
                'lastname' => $form['lastname'],
                'gender' => $form['gender'],
                'nationality' => $form['nationality'] !== '' ? $form['nationality'] : null,
                'contact_number' => $form['contact_number'] !== '' ? $form['contact_number'] : null,
            ]);
            set_flash('success', 'User created successfully.');
            redirect('admin_users.php');
        } catch (PDOException $e) {
            $errors[] = 'Failed to create user. Username or email may already exist.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h1 class="h3 mb-0">Create User</h1>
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
                                <div class="col-md-6">
                                    <label class="form-label">Username</label>
                                    <input class="form-control" type="text" name="username" value="<?= e($form['username']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input class="form-control" type="email" name="email" value="<?= e($form['email']) ?>" required>
                                </div>
                            </div>

                            <div class="row g-3 mt-1">
                                <div class="col-md-6">
                                    <label class="form-label">First Name</label>
                                    <input class="form-control" type="text" name="firstname" value="<?= e($form['firstname']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Last Name</label>
                                    <input class="form-control" type="text" name="lastname" value="<?= e($form['lastname']) ?>" required>
                                </div>
                            </div>

                            <div class="row g-3 mt-1">
                                <div class="col-md-6">
                                    <label class="form-label">Role</label>
                                    <select class="form-select" name="role">
                                        <option value="user" <?= $form['role'] === 'user' ? 'selected' : '' ?>>user</option>
                                        <option value="admin" <?= $form['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Gender</label>
                                    <select class="form-select" name="gender">
                                        <option value="male" <?= $form['gender'] === 'male' ? 'selected' : '' ?>>male</option>
                                        <option value="female" <?= $form['gender'] === 'female' ? 'selected' : '' ?>>female</option>
                                        <option value="other" <?= $form['gender'] === 'other' ? 'selected' : '' ?>>other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3 mt-1">
                                <div class="col-md-6">
                                    <label class="form-label">Nationality</label>
                                    <input class="form-control" type="text" name="nationality" value="<?= e($form['nationality']) ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Contact Number</label>
                                    <input class="form-control" type="text" name="contact_number" value="<?= e($form['contact_number']) ?>">
                                </div>
                            </div>

                            <div class="row g-3 mt-1">
                                <div class="col-md-6">
                                    <label class="form-label">Password</label>
                                    <input class="form-control" type="password" name="password" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Confirm Password</label>
                                    <input class="form-control" type="password" name="confirm_password" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary mt-3">Create User</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
