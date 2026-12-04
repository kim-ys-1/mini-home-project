<?php
declare(strict_types=1);

// 관리자 페이지 맨 위에서 include 하면 서버에서 권한을 다시 검증합니다.
// (메뉴를 숨기는 것만으로는 보안이 되지 않습니다.)
require_login();
if (!is_admin()) {
    $u = current_user();
    log_security($u['id'] ?? null, '권한 없는 관리자 페이지 접근 시도: ' . ($_SERVER['REQUEST_URI'] ?? ''));
    abort(403, '관리자만 접근할 수 있는 페이지입니다.');
}
