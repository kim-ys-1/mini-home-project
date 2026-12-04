<?php
// 공통 헤더: <head> + <body> 시작 + 상단 내비게이션
// 사용 전에 $pageTitle, $activeMenu, $pageCss(배열)를 설정할 수 있습니다.
$pageTitle  = $pageTitle ?? '';
$activeMenu = $activeMenu ?? '';
$pageCss    = $pageCss ?? [];
$me         = current_user();

$menus = [
    'home'      => ['index.php',      '홈',     'home'],
    'board'     => ['board/list.php', '게시판', 'message'],
    'guestbook' => ['guestbook.php',  '방명록', 'mail'],
];
if ($me && $me['role'] === 'admin') {
    $menus['admin'] = ['admin/index.php', '관리자', 'shield'];
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle !== '' ? $pageTitle . ' · ' . SITE_NAME : SITE_NAME) ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/variable/pretendardvariable-dynamic-subset.min.css">
  <link rel="stylesheet" href="<?= e(asset('css/variables.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/base.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/components.css')) ?>">
<?php foreach ($pageCss as $css): ?>
  <link rel="stylesheet" href="<?= e(asset('css/' . $css)) ?>">
<?php endforeach; ?>
</head>
<body>
<header class="navbar">
  <a class="brand" href="<?= e(url('index.php')) ?>">
    <span class="brand-mark"><?= icon('home', 18) ?></span>
    <span><?= e(SITE_NAME) ?></span>
  </a>
  <button type="button" class="nav-toggle" data-nav-toggle aria-label="메뉴 열기" aria-expanded="false">
    <?= icon('menu', 20) ?>
  </button>

  <div class="nav-collapse" id="nav-collapse">
    <nav class="nav-menu" aria-label="주요 메뉴">
<?php foreach ($menus as $key => [$path, $label, $ico]): ?>
      <a class="nav-link<?= $activeMenu === $key ? ' active' : '' ?>" href="<?= e(url($path)) ?>"<?= $activeMenu === $key ? ' aria-current="page"' : '' ?>>
        <?= icon($ico, 16) ?><span><?= e($label) ?></span>
      </a>
<?php endforeach; ?>
    </nav>

    <div class="nav-actions">
      <form class="nav-search" action="<?= e(url('board/list.php')) ?>" method="get" role="search">
        <?= icon('search', 16) ?>
        <input type="search" name="q" placeholder="게시글 검색" maxlength="50" aria-label="게시글 검색">
      </form>
<?php if ($me): ?>
      <span class="nav-user"><?= icon('user', 16) ?><?= e($me['username']) ?></span>
      <form action="<?= e(url('logout.php')) ?>" method="post">
        <?= csrf_field() ?>
        <button type="submit" class="btn secondary sm"><?= icon('log-out', 15) ?>로그아웃</button>
      </form>
<?php else: ?>
      <a class="btn secondary sm" href="<?= e(url('login.php')) ?>"><?= icon('lock', 15) ?>로그인</a>
      <a class="btn primary sm" href="<?= e(url('register.php')) ?>"><?= icon('user-plus', 15) ?>회원가입</a>
<?php endif; ?>
    </div>
  </div>
</header>
