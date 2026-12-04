<?php
declare(strict_types=1);

// CSRF 토큰: 모든 POST 폼에 csrf_field()를 넣고, 처리 전에 csrf_verify()를 호출합니다.
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        log_security($_SESSION['user_id'] ?? null, 'CSRF 토큰 검증 실패: ' . ($_SERVER['REQUEST_URI'] ?? ''));
        abort(400, '요청이 만료되었거나 올바르지 않습니다. 페이지를 새로고침한 뒤 다시 시도해 주세요.');
    }
}
