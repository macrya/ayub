<?php
// includes/db.php — Database connection & schema

define('DB_FILE', __DIR__ . '/../attendance.db');

function getDb(): SQLite3 {
    static $db = null;
    if ($db === null) {
        $db = new SQLite3(DB_FILE);
        $db->busyTimeout(5000);
        $db->exec("PRAGMA journal_mode=WAL;");
        createSchema($db);
        seedData($db);
    }
    return $db;
}

function createSchema(SQLite3 $db): void {
    $db->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id           INTEGER PRIMARY KEY AUTOINCREMENT,
            full_name    TEXT NOT NULL,
            email        TEXT NOT NULL UNIQUE,
            password     TEXT NOT NULL,
            created_at   DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS students (
            id          INTEGER PRIMARY KEY AUTOINCREMENT,
            name        TEXT NOT NULL,
            student_id  TEXT NOT NULL UNIQUE,
            class       TEXT NOT NULL,
            created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS attendance (
            id          INTEGER PRIMARY KEY AUTOINCREMENT,
            student_id  INTEGER NOT NULL,
            date        TEXT NOT NULL,
            status      TEXT NOT NULL CHECK(status IN ('present','absent','late','excused')),
            note        TEXT DEFAULT '',
            created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE(student_id, date),
            FOREIGN KEY(student_id) REFERENCES students(id)
        );
    ");
}

function seedData(SQLite3 $db): void {
    if ($db->querySingle("SELECT COUNT(*) FROM students") > 0) return;

    $samples = [
        ['Alice Johnson',  'S001', 'Grade 10-A'],
        ['Bob Martinez',   'S002', 'Grade 10-A'],
        ['Carol White',    'S003', 'Grade 10-A'],
        ['David Kim',      'S004', 'Grade 10-B'],
        ['Emma Davis',     'S005', 'Grade 10-B'],
        ['Frank Wilson',   'S006', 'Grade 10-B'],
    ];
    $stmt = $db->prepare("INSERT INTO students(name, student_id, class) VALUES(:n, :s, :c)");
    foreach ($samples as [$n, $s, $c]) {
        $stmt->bindValue(':n', $n);
        $stmt->bindValue(':s', $s);
        $stmt->bindValue(':c', $c);
        $stmt->execute();
        $stmt->reset();
    }
}
