<?php
require __DIR__ . '/../includes/bootstrap.php';

// 로그아웃은 POST + CSRF 토큰으로만 처리합니다.
if (!is_post()) {
    redirect('index.php');
}
csrf_verify();

if (is_logged_in()) {
    log_security((int)$_SESSION['user_id'], '로그아웃');
}
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

// 안내 메시지를 위해 새 세션 시작
session_start();
session_regenerate_id(true);
flash('success', '로그아웃되었습니다.');
redirect('index.php');
