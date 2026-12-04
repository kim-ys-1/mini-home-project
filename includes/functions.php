<?php
declare(strict_types=1);

// ---------- 출력·주소 ----------
function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return APP_URL . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

// ---------- 입력 ----------
function str_len(string $s): int
{
    return mb_strlen($s, 'UTF-8');
}

function old(string $key, string $default = ''): string
{
    return e($_POST[$key] ?? $default);
}

function get_int(string $key, int $default = 0): int
{
    $v = filter_var($_GET[$key] ?? null, FILTER_VALIDATE_INT);
    return $v === false || $v === null ? $default : (int)$v;
}

function post_int(string $key, int $default = 0): int
{
    $v = filter_var($_POST[$key] ?? null, FILTER_VALIDATE_INT);
    return $v === false || $v === null ? $default : (int)$v;
}

// ---------- 안내 메시지(토스트) ----------
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $message];
}

function pull_flashes(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

// ---------- 오류 페이지 ----------
function abort(int $code, string $message = ''): never
{
    http_response_code($code);
    $titles = [403 => '접근할 수 없습니다', 404 => '페이지를 찾을 수 없습니다', 400 => '잘못된 요청입니다'];
    $pageTitle = $titles[$code] ?? '오류';
    $title = $pageTitle;
    require __DIR__ . '/header.php';
    ?>
    <main class="page narrow">
      <section class="panel">
        <div class="card center">
          <h1 class="page-title"><?= e((string)$code) ?></h1>
          <p class="page-desc"><?= e($message !== '' ? $message : $title) ?></p>
          <a class="btn primary" href="<?= e(url('index.php')) ?>">홈으로 돌아가기</a>
        </div>
      </section>
    </main>
    <?php
    require __DIR__ . '/footer.php';
    exit;
}

// ---------- 날짜 ----------
function fmt_date(?string $datetime, bool $withTime = false): string
{
    if (!$datetime) {
        return '-';
    }
    $ts = strtotime($datetime);
    return $ts ? date($withTime ? 'Y-m-d H:i' : 'Y-m-d', $ts) : '-';
}

// ---------- 보안 로그 ----------
function log_security(?int $userId, string $action): void
{
    $ip = client_ip();
    try {
        $stmt = db()->prepare('INSERT INTO security_logs (user_id, action, ip) VALUES (?, ?, ?)');
        $stmt->execute([$userId, mb_substr($action, 0, 250), $ip]);
    } catch (Throwable $e) {
        error_log('보안 로그 저장 실패: ' . $e->getMessage());
    }
    $line = sprintf("[%s] ip=%s user=%s %s\n", date('Y-m-d H:i:s'), $ip, $userId ?? '-', str_replace(["\r", "\n"], ' ', $action));
    @file_put_contents(ROOT_PATH . '/logs/security.log', $line, FILE_APPEND | LOCK_EX);
}

// ---------- 페이지네이션 ----------
function paginate(int $total, int $perPage, int $page): array
{
    $pages  = max(1, (int)ceil($total / $perPage));
    $page   = min(max(1, $page), $pages);
    return ['page' => $page, 'pages' => $pages, 'offset' => ($page - 1) * $perPage, 'perPage' => $perPage, 'total' => $total];
}

function render_pagination(array $pg, string $basePath, array $params = []): string
{
    if ($pg['pages'] <= 1) {
        return '';
    }
    $link = static function (int $p) use ($basePath, $params): string {
        $params['page'] = $p;
        return e(url($basePath) . '?' . http_build_query($params));
    };
    $start = max(1, $pg['page'] - 2);
    $end   = min($pg['pages'], $start + 4);
    $start = max(1, $end - 4);

    $html = '<nav class="pagination" aria-label="페이지 이동">';
    $html .= $pg['page'] > 1
        ? '<a class="page-btn" href="' . $link($pg['page'] - 1) . '" aria-label="이전">' . icon('chevron-left', 16) . '</a>'
        : '<span class="page-btn disabled">' . icon('chevron-left', 16) . '</span>';
    for ($i = $start; $i <= $end; $i++) {
        $html .= $i === $pg['page']
            ? '<span class="page-btn active" aria-current="page">' . $i . '</span>'
            : '<a class="page-btn" href="' . $link($i) . '">' . $i . '</a>';
    }
    $html .= $pg['page'] < $pg['pages']
        ? '<a class="page-btn" href="' . $link($pg['page'] + 1) . '" aria-label="다음">' . icon('chevron-right', 16) . '</a>'
        : '<span class="page-btn disabled">' . icon('chevron-right', 16) . '</span>';
    return $html . '</nav>';
}

// ---------- 아이콘 (Lucide 스타일 인라인 SVG) ----------
function icon(string $name, int $size = 18): string
{
    static $paths = [
        'home'          => '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        'message'       => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
        'user'          => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'users'         => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'user-plus'     => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/>',
        'lock'          => '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'search'        => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'pen'           => '<path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
        'trash'         => '<path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>',
        'megaphone'     => '<path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>',
        'mail'          => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'bar-chart'     => '<line x1="12" x2="12" y1="20" y2="10"/><line x1="18" x2="18" y1="20" y2="4"/><line x1="6" x2="6" y1="20" y2="16"/>',
        'log-out'       => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/>',
        'menu'          => '<line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/>',
        'shield'        => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>',
        'file-text'     => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><line x1="8" x2="16" y1="13" y2="13"/><line x1="8" x2="16" y1="17" y2="17"/>',
        'chevron-left'  => '<path d="m15 18-6-6 6-6"/>',
        'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
        'check-circle'  => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
        'alert-circle'  => '<circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>',
        'plus'          => '<path d="M5 12h14"/><path d="M12 5v14"/>',
        'eye'           => '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
    ];
    $inner = $paths[$name] ?? '';
    return '<svg class="icon" xmlns="http://www.w3.org/2000/svg" width="' . $size . '" height="' . $size
        . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . $inner . '</svg>';
}
