<?php
declare(strict_types=1);

require_once __DIR__ . '/../components/auth.php';
require_once __DIR__ . '/../components/pdo.php';

if (is_logged_in()) {
    redirect_by_role();
}

$error = '';
$loginInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginInput = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($loginInput === '' || $password === '') {
        $error = 'Username/email and password are required.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT id, username, email, password_hash, role, firstname, lastname
             FROM users
             WHERE username = :login_username OR email = :login_email
             LIMIT 1'
        );
        $stmt->execute([
            'login_username' => $loginInput,
            'login_email' => $loginInput,
        ]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['firstname'] = $user['firstname'];
            $_SESSION['lastname'] = $user['lastname'];
            redirect_by_role();
        }

        $error = 'Invalid login credentials.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - User Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="h3 mb-2">Login</h1>
                        <p class="text-muted mb-4">Use username or email to sign in.</p>
                        <form method="post">
                            <div class="mb-3">
                                <label for="login" class="form-label">Username or Email</label>
                                <input type="text" id="login" name="login" class="form-control" value="<?= e($loginInput) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" id="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                            <?php if ($error !== ''): ?>
                                <div class="alert alert-danger mt-3 mb-0"><?= e($error) ?></div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
