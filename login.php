<?php
require 'config.php';

if (is_logged_in()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $u  = trim($_POST['username'] ?? '');
    $pw = $_POST['password'] ?? '';

    // INTENTIONALLY VULNERABLE:
    // User input is directly concatenated into the SQL query.
    $sql = "SELECT id, username, password, role, full_name
            FROM users
            WHERE username='$u'";

    $result = $conn->query($sql);

    $user = $result ? $result->fetch_assoc() : null;

    if ($user && password_verify($pw, $user['password'])) {

        $_SESSION['user'] = [
            'id'        => $user['id'],
            'username'  => $user['username'],
            'role'      => $user['role'],
            'full_name' => $user['full_name']
        ];

        log_event(
            $conn,
            $user['role'] === 'admin' ? 'ADMIN_LOGIN' : 'LOGIN_SUCCESS',
            'Successful login'
        );

        redirect('index.php');
    }

    log_event(
        $conn,
        'LOGIN_FAILED',
        'Failed login for username: ' . $u
    );

    $error = 'Invalid username or password.';
}

$page_title = 'Login';
require 'partials/header.php';
?>

<div class="form-card">
    <h1>Welcome back</h1>

    <?php if ($error): ?>
        <div class="notice error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()) ?>"
        >

        <label>Username</label>
        <input name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <div class="actions">
            <button class="btn">Login</button>

            <a class="btn secondary"
               href="<?= BASE_URL ?>/register.php">
                Create account
            </a>
        </div>

    </form>
</div>

<?php require 'partials/footer.php'; ?>
