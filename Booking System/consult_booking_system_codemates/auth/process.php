<?php
// Registration and login processing.
if ($a === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $mat = trim($_POST['matric'] ?? '');
    $pw = $_POST['password'] ?? '';
    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $mat && strlen($pw) >= 8) {
        try {
            $q = $pdo->prepare("INSERT INTO users(name,email,password_hash,role,matric_number) VALUES(?,?,?,'Student',?)");
            $q->execute([$name, $email, password_hash($pw, PASSWORD_DEFAULT), $mat]);
            flash('Account created. Please log in.');
            go('index.php');
        } catch (Throwable $e) { $err = 'Email or matric number already exists.'; }
    } else { $err = 'Complete all fields. Password must be at least 8 characters.'; }
}
if ($a === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $q = $pdo->prepare("SELECT * FROM users WHERE email=? AND is_active=1");
    $q->execute([strtolower(trim($_POST['email'] ?? ''))]);
    $u = $q->fetch();
    if (!$u || !password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        $err = 'Invalid email or password.';
    } else {
        session_regenerate_id(true);
        unset($u['password_hash']);
        $_SESSION['user'] = $u;
        go('index.php');
    }
}
