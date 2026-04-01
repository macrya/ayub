<?php
// includes/actions.php

function handleAddStudent(SQLite3 $db): void {
    $name = trim($_POST['name'] ?? '');
    $student_id = trim($_POST['student_id'] ?? '');
    $class = trim($_POST['class'] ?? '');
    if ($name && $student_id && $class) {
        $stmt = $db->prepare("INSERT INTO students (name, student_id, class) VALUES (:name, :student_id, :class)");
        if ($stmt) {
            $stmt->bindValue(':name', $name);
            $stmt->bindValue(':student_id', $student_id);
            $stmt->bindValue(':class', $class);
            try {
                $stmt->execute();
                flash('Student added successfully.');
            } catch (Exception $e) {
                flash('Error adding student.', 'error');
            }
        }
    } else {
        flash('All fields are required.', 'error');
    }
    header('Location: index.php?action=students');
    exit;
}

function handleDeleteStudent(SQLite3 $db): void {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $stmt = $db->prepare("DELETE FROM students WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        flash('Student deleted.');
    }
    header('Location: index.php?action=students');
    exit;
}

function handleSaveAttendance(SQLite3 $db): void {
    $date = $_POST['date'] ?? date('Y-m-d');
    $attendance = $_POST['attendance'] ?? [];
    $notes = $_POST['note'] ?? [];
    
    $stmt = $db->prepare("INSERT INTO attendance (student_id, date, status, note) VALUES (:sid, :date, :status, :note) 
                          ON CONFLICT(student_id, date) DO UPDATE SET status=excluded.status, note=excluded.note");
    foreach ($attendance as $sid => $status) {
        $stmt->bindValue(':sid', $sid);
        $stmt->bindValue(':date', $date);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':note', $notes[$sid] ?? '');
        $stmt->execute();
        $stmt->reset();
    }
    flash('Attendance saved successfully.');
    header('Location: index.php?action=dashboard');
    exit;
}
