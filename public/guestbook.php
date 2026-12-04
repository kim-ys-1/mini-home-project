<?php
require __DIR__ . '/../includes/bootstrap.php';

$me     = current_user();
$errors = [];

if (is_post()) {
    csrf_verify();
    $action = (string)($_POST['action'] ?? 'add');

    if ($action === 'delete') {
        // 작성자 본인 또는 관리자만 삭제 가능
        require_login();
        $gid  = post_int('id');
        $stmt = db()->prepare('SELECT id, user_id FROM guestbook WHERE id = ?');
        $stmt->execute([$gid]);
        $row = $stmt->fetch();
        if ($row && ($me['role'] === 'admin' || (int)$row['user_id'] === (int)$me['id'])) {
            db()->prepare('DELETE FROM guestbook WHERE id = ?')->execute([$gid]);
            log_security((int)$me['id'], '방명록 삭제: #' . $gid);
            flash('success', '방명록 메시지를 삭제했습니다.');
        } else {
            log_security((int)$me['id'], '방명록 삭제 권한 없음: #' . $gid);
            flash('error', '삭제할 수 없는 메시지입니다.');
        }
        redirect('guestbook.php');
    }

    // 새 메시지 등록
    $name    = $me ? $me['username'] : trim((string)($_POST['name'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));

    if (str_len($name) < 1 || str_len($name) > 20) {
        $errors[] = '이름은 1~20자로 입력해 주세요.';
    }
    if (str_len($message) < 1 || str_len($message) > 300) {
        $errors[] = '메시지는 1~300자로 입력해 주세요.';
    }
    // 도배 방지: 10초에 한 번만 등록
    if (!$errors && isset($_SESSION['gb_last']) && time() - $_SESSION['gb_last'] < 10) {
        $errors[] = '잠시 후에 다시 등록해 주세요. (10초 간격)';
    }

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO guestbook (user_id, name, message) VALUES (?, ?, ?)');
        $stmt->execute([$me ? (int)$me['id'] : null, $name, $message]);
        $_SESSION['gb_last'] = time();
        flash('success', '방명록에 메시지를 남겼습니다.');
        redirect('guestbook.php');
    }
}

$pg = paginate((int)db()->query('SELECT COUNT(*) FROM guestbook')->fetchColumn(), GUESTBOOK_PER_PAGE, get_int('page', 1));
$stmt = db()->prepare('SELECT id, user_id, name, message, created_at FROM guestbook ORDER BY id DESC LIMIT :l OFFSET :o');
$stmt->bindValue(':l', $pg['perPage'], PDO::PARAM_INT);
$stmt->bindValue(':o', $pg['offset'], PDO::PARAM_INT);
$stmt->execute();
$items = $stmt->fetchAll();

$pageTitle  = '방명록';
$activeMenu = 'guestbook';
$pageCss    = ['pages/guestbook.css'];
require __DIR__ . '/../includes/header.php';
?>
<main class="page">
  <section class="panel">
    <h1 class="page-title">방명록</h1>
    <p class="page-desc">방문 기념으로 짧은 메시지를 남겨 주세요.</p>

    <div class="card">
      <h2 class="card-title"><?= icon('pen', 20) ?>메시지 남기기</h2>
<?php if ($errors): ?>
      <div class="form-error" role="alert">
        <?= icon('alert-circle', 16) ?>
        <ul><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
      </div>
<?php endif; ?>
      <form method="post" action="<?= e(url('guestbook.php')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">
<?php if (!$me): ?>
        <div class="field">
          <label for="name">이름</label>
          <div class="input-wrap">
            <?= icon('user', 16) ?>
            <input class="input" type="text" id="name" name="name" value="<?= old('name') ?>" placeholder="이름 (1~20자)" maxlength="20" required>
          </div>
        </div>
<?php else: ?>
        <p class="hint">‘<?= e($me['username']) ?>’ 이름으로 등록됩니다.</p>
<?php endif; ?>
        <div class="field">
          <label for="message">메시지</label>
          <textarea class="textarea" id="message" name="message" placeholder="하고 싶은 말을 남겨 주세요" maxlength="300" data-counter="#msg-count" required><?= old('message') ?></textarea>
          <div class="counter" id="msg-count"></div>
        </div>
        <div class="actions"><button type="submit" class="btn primary">등록하기</button></div>
      </form>
    </div>

    <div class="card">
      <h2 class="card-title"><?= icon('mail', 20) ?>방명록 (<?= number_format($pg['total']) ?>)</h2>
<?php if (!$items): ?>
      <p class="empty">첫 번째 방명록을 남겨 보세요!</p>
<?php else: ?>
      <div class="gb-list">
<?php foreach ($items as $g):
    $canDelete = $me && ($me['role'] === 'admin' || (int)$g['user_id'] === (int)$me['id']); ?>
        <article class="gb-item">
          <header>
            <span class="who"><?= icon('user', 14) ?><?= e($g['name']) ?></span>
            <div class="row">
              <span class="when"><?= e(fmt_date($g['created_at'], true)) ?></span>
<?php if ($canDelete): ?>
              <form class="inline-form" method="post" action="<?= e(url('guestbook.php')) ?>" data-confirm="이 메시지를 삭제할까요?">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
                <button type="submit" class="btn soft-lavender sm"><?= icon('trash', 14) ?>삭제</button>
              </form>
<?php endif; ?>
            </div>
          </header>
          <p><?= e($g['message']) ?></p>
        </article>
<?php endforeach; ?>
      </div>
<?php endif; ?>
      <?= render_pagination($pg, 'guestbook.php') ?>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
