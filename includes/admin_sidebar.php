<?php
// 관리자 페이지 공통 사이드바. $adminActive = 'dashboard' | 'members' | 'posts'
$adminActive = $adminActive ?? 'dashboard';
$items = [
    'dashboard' => ['admin/index.php',   '대시보드',   'bar-chart'],
    'members'   => ['admin/members.php', '회원 관리',  'users'],
    'posts'     => ['admin/posts.php',   '게시글 관리', 'file-text'],
];
?>
<aside class="admin-sidebar card">
  <h2 class="side-title"><?= icon('shield', 18) ?>관리자</h2>
  <nav>
<?php foreach ($items as $key => [$path, $label, $ico]): ?>
    <a class="side-link<?= $adminActive === $key ? ' active' : '' ?>" href="<?= e(url($path)) ?>"><?= icon($ico, 16) ?><?= e($label) ?></a>
<?php endforeach; ?>
  </nav>
</aside>
