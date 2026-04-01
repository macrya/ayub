<?php
// index.php — Front controller / router

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/queries.php';
require_once __DIR__ . '/includes/actions.php';

session_start();

// ── Auth gate ──────────────────────────────────────────────────────────────
requireLogin();

$db     = getDb();
$action = $_GET['action'] ?? 'dashboard';

// ── Logout ─────────────────────────────────────────────────────────────────
if ($action === 'logout') logoutAdmin();

// ── Handle POST/action requests ────────────────────────────────────────────
if ($action === 'add_student'     && $_SERVER['REQUEST_METHOD'] === 'POST') handleAddStudent($db);
if ($action === 'delete_student'  && isset($_GET['id']))                     handleDeleteStudent($db);
if ($action === 'save_attendance' && $_SERVER['REQUEST_METHOD'] === 'POST') handleSaveAttendance($db);

// ── Map actions to page files & titles ─────────────────────────────────────
$pages = [
    'dashboard'       => ['file' => 'pages/dashboard.php',      'title' => 'Dashboard Overview'],
    'take_attendance' => ['file' => 'pages/take_attendance.php', 'title' => 'Take Attendance'],
    'students'        => ['file' => 'pages/students.php',        'title' => 'Manage Students'],
    'reports'         => ['file' => 'pages/reports.php',         'title' => 'Attendance Reports'],
];

if (!isset($pages[$action])) {
    header('Location: index.php?action=dashboard');
    exit;
}

$pageTitle = $pages[$action]['title'];
$pageFile  = __DIR__ . '/' . $pages[$action]['file'];

// ── Render ──────────────────────────────────────────────────────────────────
require __DIR__ . '/includes/layout_header.php';
require $pageFile;
require __DIR__ . '/includes/layout_footer.php';

$db->close();
