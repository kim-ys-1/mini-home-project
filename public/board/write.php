<?php
require __DIR__ . '/../../includes/bootstrap.php';
require_login();
$me = current_user();

// id가 있으면 수정, 없으면 새 글
$id   = is_post() ? post_int('id') : get_int('id');
$post = null;
if ($id > 0) {
    $stmt = db()->prepare('SELECT * FROM posts WHERE id = ?');
    $stmt->execute([$id]);
    $post = $stmt->fetch();
    if (!$post) {
        abort(404, '존재하지 않는 게시글입니다.');
    }
    if ($me['role'] !== 'admin' && (int)$post['user_id'] !== (int)$me['id']) {
        log_security((int)$me['id'], '타인 게시글 수정 시도: post#' . $id);
        abort(403, '본인이 작성한 글만 수정할 수 있습니다.');
    }
}

$errors  = [];
$title   = $post['title'] ?? '';
$content = $post['content'] ?? '';

if (is_post()) {
    csrf_verify();
    $title   = trim((string)($_POST['title'] ?? ''));
    $content = trim((string)($_POST['content'] ?? ''));

    if (str_len($title) < 2 || str_len($title) > 100) {
        $errors[] = '제목은 2~100자로 입력해 주세요.';
    }
    if (str_len($content) < 1 || str_len($content) > 5000) {
        $errors[] = '내용은 1~5000자로 입력해 주세요.';
    }

    if (!$errors) {
        if ($post) {
            $stmt = db()->prepare('UPDATE posts SET title = ?, content = ?, updated_at = NOW() WHERE id = ?');
            $stmt->execute([$title, $content, $id]);
            flash('success', '게시글이 수정되었습니다.');
            redirect('board/view.php?id=' . $id);
        }
        $stmt = db()->prepare('INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)');
        $stmt->execute([(int)$me['id'], $title, $content]);
        flash('success', '게시글이 등록되었습니다.');
        redirect('board/view.php?id=' . (int)db()->lastInsertId());
    }
}

$isEdit     = $post !== null;
$pageTitle  = $isEdit ? '글 수정' : '글쓰기';
$activeMenu = 'board';
$pageCss    = ['pages/board.css'];
require __DIR__ . '/../../includes/header.php';
?>
<main class="page">
  <section class="panel">
    <h1 class="page-title"><?= $isEdit ? '글 수정' : '글쓰기' ?></h1>
    <p class="page-desc">제목과 내용을 입력한 뒤 등록해 주세요.</p>

    <div class="card">
<?php if ($errors): ?>
      <div class="form-error" role="alert">
        <?= icon('alert-circle', 16) ?>
        <ul><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
      </div>
<?php endif; ?>

      <form method="post" action="<?= e(url('board/write.php')) ?>">
        <?= csrf_field() ?>
<?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
<?php endif; ?>
        <div class="field">
          <label for="title">제목</label>
          <input class="input" type="text" id="title" name="title" value="<?= e($title) ?>" placeholder="제목을 입력하세요" maxlength="100" required>
        </div>
        <div class="field">
          <label for="content">내용</label>
          <textarea class="textarea" id="content" name="content" placeholder="내용을 입력하세요" maxlength="5000" data-counter="#content-count" required><?= e($content) ?></textarea>
          <div class="counter" id="content-count"></div>
        </div>
        <div class="actions">
          <a class="btn secondary" href="<?= e($isEdit ? url('board/view.php?id=' . $id) : url('board/list.php')) ?>">취소</a>
          <button type="submit" class="btn primary"><?= $isEdit ? '수정하기' : '등록하기' ?></button>
        </div>
      </form>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
