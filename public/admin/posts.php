<?php
require __DIR__ . '/../../includes/bootstrap.php';
require __DIR__ . '/../../includes/admin_only.php';

$me = current_user();

if (is_post()) {
    csrf_verify();
    $pid  = post_int('id');
    $stmt = db()->prepare('SELECT id, title FROM posts WHERE id = ?');
    $stmt->execute([$pid]);
    $post = $stmt->fetch();
    if ($post) {
        db()->prepare('DELETE FROM posts WHERE id = ?')->execute([$pid]);
        log_security((int)$me['id'], '관리자 게시글 삭제: post#' . $pid . ' ' . mb_substr($post['title'], 0, 30));
        flash('success', '게시글을 삭제했습니다.');
    } else {
        flash('error', '이미 삭제되었거나 존재하지 않는 게시글입니다.');
    }
    redirect('admin/posts.php?page=' . get_int('page', 1));
}

$pg = paginate((int)db()->query('SELECT COUNT(*) FROM posts')->fetchColumn(), 10, get_int('page', 1));
$stmt = db()->prepare(
    'SELECT p.id, p.title, p.views, p.created_at, u.username
       FROM posts p JOIN users u ON u.id = p.user_id
      ORDER BY p.id DESC LIMIT :l OFFSET :o'
);
$stmt->bindValue(':l', $pg['perPage'], PDO::PARAM_INT);
$stmt->bindValue(':o', $pg['offset'], PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();

$pageTitle   = '게시글 관리';
$activeMenu  = 'admin';
$adminActive = 'posts';
$pageCss     = ['pages/admin.css'];
require __DIR__ . '/../../includes/header.php';
?>
<main class="page">
  <div class="admin-layout">
    <?php require __DIR__ . '/../../includes/admin_sidebar.php'; ?>
    <section class="panel">
      <h1 class="page-title">게시글 관리</h1>
      <p class="page-desc">부적절한 게시글을 확인하고 삭제할 수 있습니다.</p>

      <div class="table-wrap">
        <table class="table">
          <thead><tr><th class="num">번호</th><th class="col-title">제목</th><th>작성자</th><th>작성일</th><th class="center">조회</th><th>관리</th></tr></thead>
          <tbody>
<?php if (!$posts): ?>
            <tr><td colspan="6" class="empty">게시글이 없습니다.</td></tr>
<?php endif; ?>
<?php foreach ($posts as $p): ?>
            <tr>
              <td class="num"><?= (int)$p['id'] ?></td>
              <td class="col-title"><a href="<?= e(url('board/view.php?id=' . (int)$p['id'])) ?>"><?= e($p['title']) ?></a></td>
              <td class="nowrap"><?= e($p['username']) ?></td>
              <td class="nowrap"><?= e(fmt_date($p['created_at'])) ?></td>
              <td class="center"><?= number_format((int)$p['views']) ?></td>
              <td>
                <form class="inline-form" method="post" action="<?= e(url('admin/posts.php?page=' . $pg['page'])) ?>" data-confirm="이 게시글을 삭제할까요? 되돌릴 수 없습니다.">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                  <button type="submit" class="btn soft-lavender sm"><?= icon('trash', 14) ?>삭제</button>
                </form>
              </td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?= render_pagination($pg, 'admin/posts.php') ?>
    </section>
  </div>
</main>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
