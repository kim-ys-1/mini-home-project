<?php
declare(strict_types=1);

// 모든 페이지가 가장 먼저 불러오는 파일: 설정 → 세션 → 보안 헤더 → 공통 함수
require_once __DIR__ . '/../config/config.php';

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || ($_SERVER['SERVER_PORT'] ?? '') === '443';

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name('MINIHOMESESS');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// 일정 시간 활동이 없으면 세션 만료
if (isset($_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > SESSION_IDLE_SECONDS) {
    $_SESSION = [];
    session_regenerate_id(true);
}
$_SESSION['last_activity'] = time();

// 보안 헤더 (인라인 스크립트·스타일을 쓰지 않으므로 엄격한 CSP 적용 가능)
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; "
    . "style-src 'self' https://cdn.jsdelivr.net; "
    . "font-src 'self' https://cdn.jsdelivr.net; "
    . "img-src 'self' data:; script-src 'self'; "
    . "frame-ancestors 'none'; form-action 'self'; base-uri 'self'");

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/rate_limit.php';
