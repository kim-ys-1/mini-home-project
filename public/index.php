<?php
require __DIR__ . '/../includes/bootstrap.php';

$stats = [
    'members'   => (int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'posts'     => (int)db()->query('SELECT COUNT(*) FROM posts')->fetchColumn(),
    'guestbook' => (int)db()->query('SELECT COUNT(*) FROM guestbook')->fetchColumn(),
];
$recentPosts = db()->query(
    'SELECT p.id, p.title, p.created_at, u.username
       FROM posts p JOIN users u ON u.id = p.user_id
      ORDER BY p.id DESC LIMIT 5'
)->fetchAll();
$recentGuest = db()->query('SELECT name, message, created_at FROM guestbook ORDER BY id DESC LIMIT 3')->fetchAll();

$pageTitle  = '홈';
$activeMenu = 'home';
$pageCss    = ['pages/home.css'];
require __DIR__ . '/../includes/header.php';
?>
<main class="page">
  <section class="panel">
    <div class="card hero">
      <div>
        <h1>작지만 따뜻한 공간,<br><em>Mini Home</em>에 오신 것을 환영합니다</h1>
        <p>게시판에 이야기를 나누고, 방명록에 한마디를 남겨 보세요.</p>
        <div class="actions">
          <a class="btn primary" href="<?= e(url('board/list.php')) ?>"><?= icon('message', 16) ?>게시판 가기</a>
<?php if (!is_logged_in()): ?>
          <a class="btn secondary" href="<?= e(url('register.php')) ?>"><?= icon('user-plus', 16) ?>회원가입</a>
<?php else: ?>
          <a class="btn secondary" href="<?= e(url('board/write.php')) ?>"><?= icon('pen', 16) ?>글쓰기</a>
<?php endif; ?>
        </div>
      </div>
      <div class="stat-grid">
        <div class="stat"><strong><?= number_format($stats['members']) ?></strong><span>회원</span></div>
        <div class="stat"><strong><?= number_format($stats['posts']) ?></strong><span>게시글</span></div>
        <div class="stat"><strong><?= number_format($stats['guestbook']) ?></strong><span>방명록</span></div>
      </div>
    </div>
  </section>

  <section class="panel">
    <div class="grid grid-3">
      <a class="card feature" href="<?= e(url('board/list.php')) ?>">
        <span class="ico"><?= icon('message', 24) ?></span>
        <h3>게시판</h3>
        <p>글을 읽고, 검색하고, 직접 작성해 보세요.</p>
      </a>
      <a class="card feature" href="<?= e(url('guestbook.php')) ?>">
        <span class="ico"><?= icon('mail', 24) ?></span>
        <h3>방명록</h3>
        <p>방문 기념으로 짧은 메시지를 남겨 주세요.</p>
      </a>
<?php if (is_admin()): ?>
      <a class="card feature" href="<?= e(url('admin/index.php')) ?>">
        <span class="ico"><?= icon('shield', 24) ?></span>
        <h3>관리자</h3>
        <p>회원과 게시글을 관리합니다.</p>
      </a>
<?php elseif (is_logged_in()): ?>
      <a class="card feature" href="<?= e(url('board/write.php')) ?>">
        <span class="ico"><?= icon('pen', 24) ?></span>
        <h3>글쓰기</h3>
        <p>새로운 이야기를 게시판에 올려 보세요.</p>
      </a>
<?php else: ?>
      <a class="card feature" href="<?= e(url('login.php')) ?>">
        <span class="ico"><?= icon('lock', 24) ?></span>
        <h3>로그인</h3>
        <p>로그인하면 글쓰기를 이용할 수 있어요.</p>
      </a>
<?php endif; ?>
    </div>

    <div class="two-col">
      <div class="card">
        <h2 class="card-title"><?= icon('megaphone', 20) ?>최근 게시글</h2>
<?php if (!$recentPosts): ?>
        <p class="empty">아직 게시글이 없습니다.</p>
<?php else: ?>
        <ul class="mini-list">
<?php foreach ($recentPosts as $p): ?>
          <li>
            <a href="<?= e(url('board/view.php?id=' . (int)$p['id'])) ?>"><?= e($p['title']) ?></a>
            <span class="meta"><?= e($p['username']) ?> · <?= e(fmt_date($p['created_at'])) ?></span>
          </li>
<?php endforeach; ?>
        </ul>
<?php endif; ?>
      </div>

      <div class="card">
        <h2 class="card-title"><?= icon('mail', 20) ?>최근 방명록</h2>
<?php if (!$recentGuest): ?>
        <p class="empty">아직 방명록이 없습니다.</p>
<?php else: ?>
        <ul class="mini-list">
<?php foreach ($recentGuest as $g): ?>
          <li>
            <span class="gb-quote"><?= e(mb_strimwidth($g['message'], 0, 60, '…', 'UTF-8')) ?><br><small>- <?= e($g['name']) ?></small></span>
          </li>
<?php endforeach; ?>
        </ul>
<?php endif; ?>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
