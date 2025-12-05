<?php
require_once 'config.php';
session_start();

// Helper: fetch current logged-in user record or null
function current_user() {
    if (isset($_SESSION['user_id'])) {
        $stmt = pdo()->prepare('SELECT id,name,email FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    }
    return null;
}

// Helper: check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Require login; redirects to login page
function require_auth() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

// Require guest: if logged in, go to dashboard
function require_guest() {
    if (is_logged_in()) {
        header('Location: dashboard.php');
        exit;
    }
}

// Flash messaging (simple)
function flash($msg=null) {
    if ($msg === null) {
        if (isset($_SESSION['flash'])) {
            $m = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $m;
        }
        return null;
    }
    $_SESSION['flash'] = $msg;
}

// Safe input
function e($s) {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

// Check if given user is author of ticket
function is_author($ticket_id, $user_id) {
    $stmt = pdo()->prepare('SELECT created_by FROM tickets WHERE id = ?');
    $stmt->execute([$ticket_id]);
    $r = $stmt->fetch();
    return $r && intval($r['created_by']) === intval($user_id);
}

// Check if given user is assignee of ticket
function is_assignee($ticket_id, $user_id) {
    $stmt = pdo()->prepare('SELECT assigned_to FROM tickets WHERE id = ?');
    $stmt->execute([$ticket_id]);
    $r = $stmt->fetch();
    return $r && $r['assigned_to'] !== null && intval($r['assigned_to']) === intval($user_id);
}
