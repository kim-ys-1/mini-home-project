<?php
declare(strict_types=1);

// 전역 설정: 환경변수 로드, 오류 표시, 상수 정의
define('ROOT_PATH', dirname(__DIR__));

function load_env(string $file): array
{
    $env = [];
    if (!is_readable($file)) {
        return $env;
    }
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
            continue;
        }
        [$k, $v] = explode('=', $line, 2);
        $env[trim($k)] = trim($v);
    }
    return $env;
}

$env = load_env(__DIR__ . '/.env');

// 설정값 우선순위: config/.env 파일 → 서버(컨테이너) 환경변수 → 기본값
function cfg(string $key, string $default = ''): string
{
    global $env;
    if (isset($env[$key])) {
        return $env[$key];
    }
    $value = getenv($key);
    return $value !== false ? $value : $default;
}

define('DB_HOST', cfg('DB_HOST', 'localhost'));
define('DB_NAME', cfg('DB_NAME', 'mini_home'));
define('DB_USER', cfg('DB_USER', 'minihome'));
define('DB_PASS', cfg('DB_PASS', ''));
define('APP_URL', rtrim(cfg('APP_URL', '/mini-home/public'), '/'));
define('APP_DEBUG', cfg('APP_DEBUG', '0') === '1');
define('SITE_NAME', 'Mini Home');

// 정책 값
const LOGIN_MAX_ATTEMPTS   = 5;    // 아이디+IP 기준 실패 허용 횟수
const LOGIN_IP_MAX         = 20;   // IP 기준 실패 허용 횟수
const LOGIN_LOCK_MINUTES   = 10;   // 차단 시간(분)
const SESSION_IDLE_SECONDS = 1800; // 30분 무활동 시 자동 로그아웃
const POSTS_PER_PAGE       = 10;
const GUESTBOOK_PER_PAGE   = 10;
// 존재하지 않는 아이디 로그인 시 응답 시간을 맞추기 위한 더미 해시
const DUMMY_HASH = '$2y$12$71TbEX7QYp/JPdNJIdVky.LZG1kBuN5WB0EvFtBj0aHL8zvu0.51S';

date_default_timezone_set('Asia/Seoul');

// 오류는 화면에 노출하지 않고 로그로 기록 (개발 중에만 APP_DEBUG=1)
error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', ROOT_PATH . '/logs/error.log');
