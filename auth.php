<?php
error_log("Auth.php - Before session_start. Session ID: " . (session_id() ?: 'no session'));
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    error_log("Auth.php - Session started. Session ID: " . session_id());
} else {
    error_log("Auth.php - Session already active. Session ID: " . session_id());
}

require_once 'classes/User.php';
require_once 'classes/Database.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

function login($username, $password) {
    $user = new User();
    $result = $user->login($username, $password);
    
    if ($result) {
        $_SESSION['user_id'] = $result['id'];
        $_SESSION['username'] = $result['user_name'];
        return true;
    }
    return false;
}

function loginWithUserData($userData) {
    error_log("Auth.php - loginWithUserData called. Session before: " . print_r($_SESSION, true));
    if ($userData) {
        // Сохраняем сообщение об изменении логина, если оно есть
        $loginChangeMessage = $_SESSION['login_change_message'] ?? null;
        
        $_SESSION['user_id'] = $userData['id'];
        $_SESSION['username'] = $userData['user_name'];
        
        // Восстанавливаем сообщение
        if ($loginChangeMessage) {
            $_SESSION['login_change_message'] = $loginChangeMessage;
        }
        
        error_log("Auth.php - loginWithUserData completed. Session after: " . print_r($_SESSION, true));
        return true;
    }
    return false;
}

function logout() {
    session_destroy();
    header('Location: login.php');
    exit();
}

function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

function getCurrentUsername() {
    return $_SESSION['username'] ?? '';
}

function isAdmin() {
    if (!isLoggedIn()) {
        return false;
    }
    
    $userObj = new User();
    try {
        $userStatus = $userObj->getUserStatus(getCurrentUserId());
        return $userStatus['is_admin'] == 1;
    } catch (Exception $e) {
        return false;
    }
}
?> 