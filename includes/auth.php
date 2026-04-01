<?php
// includes/auth.php — Authentication helpers

function requireLogin(): void {
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

function isLoggedIn(): bool {
    return !empty($_SESSION['admin_id']);
}

function loginAdmin(SQLite3 $db, string $email, string $password): bool {
    $email = $db->escapeString(trim($email));
    $row   = $db->querySingle("SELECT id, password, full_name FROM admins WHERE email = '$email'", true);
    if (!$row) return false;
    if (!password_verify($password, $row['password'])) return false;

    $_SESSION['admin_id']   = $row['id'];
    $_SESSION['admin_name'] = $row['full_name'];
    $_SESSION['admin_email']= $email;
    return true;
}

function registerAdmin(SQLite3 $db, string $fullName, string $email, string $password): bool|string {
    $email    = trim($email);
    $fullName = trim($fullName);

    if (strlen($password) < 8) return 'Password must be at least 8 characters.';

    $exists = $db->querySingle("SELECT id FROM admins WHERE email = '" . $db->escapeString($email) . "'");
    if ($exists) return 'An account with that email already exists.';

    $hash  = password_hash($password, PASSWORD_BCRYPT);
    $stmt  = $db->prepare("INSERT INTO admins(full_name, email, password) VALUES(:n, :e, :p)");
    $stmt->bindValue(':n', $fullName);
    $stmt->bindValue(':e', $email);
    $stmt->bindValue(':p', $hash);
    return $stmt->execute() ? true : 'Registration failed. Please try again.';
}

function logoutAdmin(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    header('Location: login.php');
    exit;
}

function currentAdminName(): string {
    return $_SESSION['admin_name'] ?? 'Admin';
}
