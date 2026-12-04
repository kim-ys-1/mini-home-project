<?php
require __DIR__ . '/../../includes/bootstrap.php';

$id = get_int('id');
$stmt = db()->prepare(
    'SELECT p.*, u.username FROM posts p JOIN users u ON u.id = p.user_id WHERE p.id = ?'
);
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) {
    abort(404, '존재하지 않거나 삭제된 게시글입니다.');
}

// 한 세션에서 같은 글은 조회수를 한 번만 올림
if (empty($_SESSION['viewed'][$id])) {
    db()->prepare('UPDATE posts SET views = views + 1 WHERE id = ?')->execute([$id]);
    $_SESSION['viewed'][$id] = true;
    $post['views']++;
}

$me = current_user();
$canEdit = $me && ($me['role'] === 'admin' || (int)$me['id'] === (int)$post['user_id']);

$pageTitle  = $post['title'];
$activeMenu = 'board';
$pageCss    = ['pages/board.css'];
require __DIR__ . '/../../includes/header.php';
?>
<main class="page">
  <section class="panel">
    <div class="card">
      <div class="post-head">
        <h1><?= e($post['title']) ?></h1>
        <div class="post-meta">
          <span><?= icon('user', 14) ?><?= e($post['username']) ?></span>
          <span><?= e(fmt_date($post['created_at'], true)) ?><?= $post['updated_at'] ? ' (수정됨)' : '' ?></span>
          <span><?= icon('eye', 14) ?>조회 <?= number_format((int)$post['views']) ?></span>
        </div>
      </div>

      <div class="post-body"><?= nl2br(e($post['content'])) ?></div>

      <div class="actions between">
        <a class="btn secondary" href="<?= e(url('board/list.php')) ?>">목록</a>
<?php if ($canEdit): ?>
        <div class="group">
          <a class="btn soft-blue" href="<?= e(url('board/write.php?id=' . (int)$post['id'])) ?>"><?= icon('pen', 15) ?>수정</a>
          <form class="inline-form" method="post" action="<?= e(url('board/delete.php')) ?>" data-confirm="이 게시글을 삭제할까요? 삭제하면 되돌릴 수 없습니다.">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">
            <button type="submit" class="btn soft-lavender"><?= icon('trash', 15) ?>삭제</button>
          </form>
        </div>
<?php endif; ?>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
