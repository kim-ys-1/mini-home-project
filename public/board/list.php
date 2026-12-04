<?php
require __DIR__ . '/../../includes/bootstrap.php';

$q = trim((string)($_GET['q'] ?? ''));
$q = mb_substr($q, 0, 50);

$where  = '';
$params = [];
if ($q !== '') {
    // LIKE 특수문자(% _ \)는 이스케이프해서 검색어로만 취급
    $like   = '%' . addcslashes($q, '%_\\') . '%';
    $where  = 'WHERE p.title LIKE :q1 OR p.content LIKE :q2';
    $params = [':q1' => $like, ':q2' => $like];
}

$stmt = db()->prepare("SELECT COUNT(*) FROM posts p $where");
$stmt->execute($params);
$pg = paginate((int)$stmt->fetchColumn(), POSTS_PER_PAGE, get_int('page', 1));

$stmt = db()->prepare(
    "SELECT p.id, p.title, p.views, p.created_at, u.username
       FROM posts p JOIN users u ON u.id = p.user_id
       $where
      ORDER BY p.id DESC
      LIMIT :limit OFFSET :offset"
);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}
$stmt->bindValue(':limit', $pg['perPage'], PDO::PARAM_INT);
$stmt->bindValue(':offset', $pg['offset'], PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();

$pageTitle  = '게시판';
$activeMenu = 'board';
$pageCss    = ['pages/board.css'];
require __DIR__ . '/../../includes/header.php';
?>
<main class="page">
  <section class="panel">
    <h1 class="page-title">게시판</h1>
    <p class="page-desc">자유롭게 이야기를 나누는 공간입니다.</p>

    <div class="toolbar">
      <form class="search-form" method="get" action="<?= e(url('board/list.php')) ?>">
        <div class="input-wrap">
          <?= icon('search', 16) ?>
          <input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="제목 또는 내용 검색" maxlength="50">
        </div>
        <button type="submit" class="btn soft-blue">검색</button>
      </form>
      <a class="btn primary" href="<?= e(url('board/write.php')) ?>"><?= icon('pen', 16) ?>글쓰기</a>
    </div>

    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr><th class="num">번호</th><th class="col-title">제목</th><th>작성자</th><th>작성일</th><th class="center">조회</th></tr>
        </thead>
        <tbody>
<?php if (!$posts): ?>
          <tr><td colspan="5" class="empty"><?= $q !== '' ? '검색 결과가 없습니다.' : '아직 게시글이 없습니다. 첫 글을 작성해 보세요!' ?></td></tr>
<?php endif; ?>
<?php foreach ($posts as $i => $p): ?>
          <tr>
            <td class="num"><?= $pg['total'] - $pg['offset'] - $i ?></td>
            <td class="col-title"><a href="<?= e(url('board/view.php?id=' . (int)$p['id'])) ?>"><?= e($p['title']) ?></a></td>
            <td class="nowrap"><?= e($p['username']) ?></td>
            <td class="nowrap"><?= e(fmt_date($p['created_at'])) ?></td>
            <td class="center"><?= number_format((int)$p['views']) ?></td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?= render_pagination($pg, 'board/list.php', $q !== '' ? ['q' => $q] : []) ?>
  </section>
</main>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
