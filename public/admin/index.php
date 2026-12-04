<?php
require __DIR__ . '/../../includes/bootstrap.php';
require __DIR__ . '/../../includes/admin_only.php';

$count = static fn(string $sql): int => (int)db()->query($sql)->fetchColumn();
$stats = [
    ['전체 회원',     $count('SELECT COUNT(*) FROM users')],
    ['전체 게시글',   $count('SELECT COUNT(*) FROM posts')],
    ['방명록 메시지', $count('SELECT COUNT(*) FROM guestbook')],
    ['오늘 가입',     $count('SELECT COUNT(*) FROM users WHERE DATE(created_at) = CURDATE()')],
];
$logs = db()->query(
    'SELECT l.action, l.ip, l.created_at, u.username
       FROM security_logs l LEFT JOIN users u ON u.id = l.user_id
      ORDER BY l.id DESC LIMIT 15'
)->fetchAll();

$pageTitle   = '관리자 대시보드';
$activeMenu  = 'admin';
$adminActive = 'dashboard';
$pageCss     = ['pages/admin.css'];
require __DIR__ . '/../../includes/header.php';
?>
<main class="page">
  <div class="admin-layout">
    <?php require __DIR__ . '/../../includes/admin_sidebar.php'; ?>
    <section class="panel">
      <h1 class="page-title">대시보드</h1>
      <p class="page-desc">사이트 현황과 최근 보안 기록을 확인합니다.</p>

      <div class="grid grid-4">
<?php foreach ($stats as [$label, $value]): ?>
        <div class="card stat-card"><strong><?= number_format($value) ?></strong><span><?= e($label) ?></span></div>
<?php endforeach; ?>
      </div>

      <div class="card">
        <h2 class="card-title"><?= icon('shield', 20) ?>최근 보안 기록</h2>
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>시간</th><th>회원</th><th class="col-title">내용</th><th>IP</th></tr></thead>
            <tbody>
<?php if (!$logs): ?>
              <tr><td colspan="4" class="empty">기록이 없습니다.</td></tr>
<?php endif; ?>
<?php foreach ($logs as $l): ?>
              <tr>
                <td class="nowrap"><?= e(fmt_date($l['created_at'], true)) ?></td>
                <td class="nowrap"><?= e($l['username'] ?? '-') ?></td>
                <td class="col-title"><?= e($l['action']) ?></td>
                <td class="nowrap"><?= e($l['ip']) ?></td>
              </tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </div>
</main>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
