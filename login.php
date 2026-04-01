<?php
// login.php — Login & Sign-up page

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

session_start();

$db = getDb();

// Already logged in? Go straight to dashboard
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$mode  = $_GET['mode'] ?? 'login'; // 'login' or 'signup'
$error = '';
$success = '';

// ── Handle Login ───────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_login'])) {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        $error = 'Please fill in all fields.';
    } elseif (loginAdmin($db, $email, $password)) {
        flash('Welcome back, ' . currentAdminName() . '!');
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid email or password.';
    }
}

// ── Handle Sign Up ─────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_signup'])) {
    $fullName  = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email']     ?? '');
    $password  = trim($_POST['password']  ?? '');
    $confirm   = trim($_POST['confirm']   ?? '');
    $mode      = 'signup';

    if (!$fullName || !$email || !$password || !$confirm) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $result = registerAdmin($db, $fullName, $email, $password);
        if ($result === true) {
            // Auto-login after signup
            loginAdmin($db, $email, $password);
            flash('Account created! Welcome, ' . currentAdminName() . '!');
            header('Location: index.php');
            exit;
        } else {
            $error = $result;
        }
    }
}

$db->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $mode === 'signup' ? 'Create Account' : 'Sign In' ?> — Attendance Tracker</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
<style>
:root {
    --bg:      #0f1117;
    --surface: #181c27;
    --surface2:#1e2436;
    --border:  #2a3050;
    --accent:  #4f8ef7;
    --green:   #34d399;
    --red:     #f87171;
    --text:    #e8eaf0;
    --muted:   #7b849e;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body {
    background: var(--bg);
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    min-height: 100vh;
    display: grid;
    grid-template-columns: 1fr 1fr;
}

/* ── Left panel ── */
.panel-left {
    background: linear-gradient(145deg, #0d1b3e 0%, #0f1117 60%);
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 56px 52px;
    position: relative;
    overflow: hidden;
}
.panel-left::before {
    content: '';
    position: absolute;
    top: -120px; right: -120px;
    width: 420px; height: 420px;
    background: radial-gradient(circle, rgba(79,142,247,.18) 0%, transparent 70%);
    pointer-events: none;
}
.panel-left::after {
    content: '';
    position: absolute;
    bottom: -80px; left: -80px;
    width: 300px; height: 300px;
    background: radial-gradient(circle, rgba(167,139,250,.12) 0%, transparent 70%);
    pointer-events: none;
}
.brand { position: relative; z-index: 1; }
.brand-logo {
    font-family: 'DM Serif Display', serif;
    font-size: 2rem;
    font-style: italic;
    line-height: 1.15;
    color: #fff;
    margin-bottom: 10px;
}
.brand-sub {
    font-size: .78rem;
    text-transform: uppercase;
    letter-spacing: .12em;
    color: var(--muted);
}
.panel-features { position: relative; z-index: 1; }
.feature {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 28px;
}
.feature-icon {
    width: 38px; height: 38px;
    border-radius: 10px;
    background: var(--surface2);
    border: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}
.feature-title { font-weight: 600; font-size: .9rem; margin-bottom: 3px; }
.feature-desc  { font-size: .78rem; color: var(--muted); line-height: 1.5; }
.panel-footer  { font-size: .72rem; color: var(--muted); position: relative; z-index: 1; }

/* ── Right panel (form) ── */
.panel-right {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 48px 40px;
    background: var(--bg);
}
.form-box {
    width: 100%;
    max-width: 380px;
}
.form-head { margin-bottom: 32px; }
.form-title {
    font-family: 'DM Serif Display', serif;
    font-size: 1.8rem;
    font-style: italic;
    margin-bottom: 6px;
}
.form-sub { font-size: .875rem; color: var(--muted); }

.tabs {
    display: flex;
    gap: 0;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 4px;
    margin-bottom: 28px;
}
.tab {
    flex: 1;
    padding: 8px;
    text-align: center;
    font-size: .85rem;
    font-weight: 500;
    color: var(--muted);
    border-radius: 7px;
    text-decoration: none;
    transition: .15s;
}
.tab.active {
    background: var(--surface2);
    color: var(--text);
    border: 1px solid var(--border);
}
.tab:hover:not(.active) { color: var(--text); }

.form-group { margin-bottom: 16px; }
label {
    display: block;
    font-size: .78rem;
    font-weight: 500;
    color: var(--muted);
    margin-bottom: 6px;
    letter-spacing: .04em;
    text-transform: uppercase;
}
input[type=text],
input[type=email],
input[type=password] {
    width: 100%;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 9px;
    padding: 11px 14px;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-size: .9rem;
    outline: none;
    transition: .15s;
}
input:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(79,142,247,.12);
}

.btn-submit {
    width: 100%;
    padding: 12px;
    border-radius: 9px;
    border: none;
    background: var(--accent);
    color: #fff;
    font-family: 'DM Sans', sans-serif;
    font-size: .95rem;
    font-weight: 600;
    cursor: pointer;
    transition: .15s;
    margin-top: 4px;
}
.btn-submit:hover { background: #3d7ce8; }

.divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 20px 0;
    color: var(--muted);
    font-size: .78rem;
}
.divider::before, .divider::after {
    content: ''; flex: 1;
    height: 1px;
    background: var(--border);
}

.alert {
    padding: 11px 14px;
    border-radius: 9px;
    font-size: .85rem;
    font-weight: 500;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.alert-error   { background: rgba(248,113,113,.12); border: 1px solid rgba(248,113,113,.3); color: #fca5a5; }
.alert-success { background: rgba(52,211,153,.12);  border: 1px solid rgba(52,211,153,.3);  color: #6ee7b7; }

.pwd-hint { font-size: .72rem; color: var(--muted); margin-top: 5px; }

/* strength meter */
.strength-bar {
    height: 3px;
    border-radius: 2px;
    background: var(--surface2);
    margin-top: 6px;
    overflow: hidden;
}
.strength-fill {
    height: 100%;
    border-radius: 2px;
    width: 0;
    transition: width .3s, background .3s;
}

@media (max-width: 768px) {
    body { grid-template-columns: 1fr; }
    .panel-left { display: none; }
    .panel-right { padding: 32px 20px; }
}
</style>
</head>
<body>

<!-- Left: Brand panel -->
<div class="panel-left">
    <div class="brand">
        <div class="brand-logo">Attendance<br>Tracker</div>
        <div class="brand-sub">Academic Management Portal</div>
    </div>

    <div class="panel-features">
        <div class="feature">
            <div class="feature-icon">📊</div>
            <div>
                <div class="feature-title">Real-time Dashboard</div>
                <div class="feature-desc">See today's attendance at a glance with live stats and trends.</div>
            </div>
        </div>
        <div class="feature">
            <div class="feature-icon">✅</div>
            <div>
                <div class="feature-title">Quick Attendance</div>
                <div class="feature-desc">Mark entire classes present, absent, late or excused in seconds.</div>
            </div>
        </div>
        <div class="feature">
            <div class="feature-icon">📋</div>
            <div>
                <div class="feature-title">Detailed Reports</div>
                <div class="feature-desc">Per-student history and full class summaries with attendance rates.</div>
            </div>
        </div>
    </div>

    <div class="panel-footer">© <?= date('Y') ?> Attendance Tracker. All rights reserved.</div>
</div>

<!-- Right: Auth form -->
<div class="panel-right">
    <div class="form-box">

        <div class="form-head">
            <div class="form-title"><?= $mode === 'signup' ? 'Create Account' : 'Welcome back' ?></div>
            <div class="form-sub"><?= $mode === 'signup' ? 'Register a new admin account.' : 'Sign in to your admin account.' ?></div>
        </div>

        <!-- Tabs -->
        <div class="tabs">
            <a href="login.php?mode=login" class="tab <?= $mode === 'login' ? 'active' : '' ?>">Sign In</a>
            <a href="login.php?mode=signup" class="tab <?= $mode === 'signup' ? 'active' : '' ?>">Sign Up</a>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-error">✕ <?= esc($error) ?></div>
        <?php endif; ?>

        <?php if ($mode === 'login'): ?>
        <!-- ── LOGIN FORM ── -->
        <form method="post" action="login.php?mode=login">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="admin@school.ac.ke"
                       value="<?= esc($_POST['email'] ?? '') ?>" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" name="_login" class="btn-submit">Sign In →</button>
        </form>

        <div class="divider">or</div>
        <p style="text-align:center;font-size:.85rem;color:var(--muted)">
            Don't have an account?
            <a href="login.php?mode=signup" style="color:var(--accent);text-decoration:none;font-weight:500">Create one →</a>
        </p>

        <?php else: ?>
        <!-- ── SIGN UP FORM ── -->
        <form method="post" action="login.php?mode=signup">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" placeholder="e.g. John Kamau"
                       value="<?= esc($_POST['full_name'] ?? '') ?>" required autofocus>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="admin@school.ac.ke"
                       value="<?= esc($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" id="pwd" placeholder="Minimum 8 characters"
                       required oninput="checkStrength(this.value)">
                <div class="strength-bar"><div class="strength-fill" id="strength-fill"></div></div>
                <div class="pwd-hint" id="pwd-hint">Use 8+ characters with letters and numbers.</div>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm" placeholder="Re-enter password" required>
            </div>
            <button type="submit" name="_signup" class="btn-submit">Create Account →</button>
        </form>

        <div class="divider">or</div>
        <p style="text-align:center;font-size:.85rem;color:var(--muted)">
            Already have an account?
            <a href="login.php?mode=login" style="color:var(--accent);text-decoration:none;font-weight:500">Sign in →</a>
        </p>
        <?php endif; ?>

    </div>
</div>

<script>
function checkStrength(val) {
    const fill = document.getElementById('strength-fill');
    const hint = document.getElementById('pwd-hint');
    let score = 0;
    if (val.length >= 8)                        score++;
    if (/[A-Z]/.test(val))                      score++;
    if (/[0-9]/.test(val))                      score++;
    if (/[^A-Za-z0-9]/.test(val))              score++;

    const levels = [
        { w: '0%',   bg: 'transparent',    msg: 'Use 8+ characters with letters and numbers.' },
        { w: '25%',  bg: '#f87171',        msg: 'Weak — try adding uppercase letters.' },
        { w: '50%',  bg: '#fbbf24',        msg: 'Fair — add numbers or symbols.' },
        { w: '75%',  bg: '#60a5fa',        msg: 'Good — one more type of character.' },
        { w: '100%', bg: '#34d399',        msg: 'Strong password!' },
    ];
    const l = levels[Math.min(score, 4)];
    fill.style.width      = l.w;
    fill.style.background = l.bg;
    hint.textContent      = l.msg;
}
</script>
</body>
</html>
