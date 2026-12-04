<?php
declare(strict_types=1);

// 로그인 상태 확인 함수 모음
function current_user(): ?array
{
    static $loaded = false;
    static $user = null;
    if ($loaded) {
        return $user;
    }
    $loaded = true;
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    $stmt = db()->prepare('SELECT id, username, email, role FROM users WHERE id = ?');
    $stmt->execute([(int)$_SESSION['user_id']]);
    $row = $stmt->fetch();
    if (!$row) {
        unset($_SESSION['user_id']); // 삭제된 회원의 세션 정리
        return null;
    }
    return $user = $row;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    $u = current_user();
    return $u !== null && $u['role'] === 'admin';
}

// 로그인하지 않았다면 로그인 페이지로 이동
function require_login(): void
{
    if (!is_logged_in()) {
        flash('error', '로그인이 필요한 서비스입니다.');
        redirect('login.php');
    }
}
