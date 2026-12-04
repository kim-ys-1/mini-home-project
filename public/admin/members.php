<?php
require __DIR__ . '/../../includes/bootstrap.php';
require __DIR__ . '/../../includes/admin_only.php';

$me = current_user();

if (is_post()) {
    csrf_verify();
    $action = (string)($_POST['action'] ?? '');
    $uid    = post_int('id');

    $stmt = db()->prepare('SELECT id, username, role FROM users WHERE id = ?');
    $stmt->execute([$uid]);
    $target = $stmt->fetch();

    if (!$target) {
        flash('error', '존재하지 않는 회원입니다.');
    } elseif ((int)$target['id'] === (int)$me['id']) {
        // 실수로 마지막 관리자가 사라지는 일을 막기 위해 본인 계정은 변경 불가
        flash('error', '본인 계정은 이 화면에서 변경하거나 삭제할 수 없습니다.');
    } elseif ($action === 'role') {
        $newRole = (string)($_POST['role'] ?? '');
        if (in_array($newRole, ['admin', 'member'], true)) {
            db()->prepare('UPDATE users SET role = ? WHERE id = ?')->execute([$newRole, $uid]);
            log_security((int)$me['id'], "권한 변경: {$target['username']} {$target['role']} → {$newRole}");
            flash('success', "{$target['username']} 님의 권한을 변경했습니다.");
        }
    } elseif ($action === 'delete') {
        db()->prepare('DELETE FROM users WHERE id = ?')->execute([$uid]);
        log_security((int)$me['id'], "회원 삭제: {$target['username']}");
        flash('success', "{$target['username']} 님을 삭제했습니다.");
    }
    redirect('admin/members.php?page=' . get_int('page', 1));
}

$pg = paginate((int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn(), 10, get_int('page', 1));
$stmt = db()->prepare('SELECT id, username, email, role, created_at FROM users ORDER BY id ASC LIMIT :l OFFSET :o');
$stmt->bindValue(':l', $pg['perPage'], PDO::PARAM_INT);
$stmt->bindValue(':o', $pg['offset'], PDO::PARAM_INT);
$stmt->execute();
$members = $stmt->fetchAll();

$pageTitle   = '회원 관리';
$activeMenu  = 'admin';
$adminActive = 'members';
$pageCss     = ['pages/admin.css'];
require __DIR__ . '/../../includes/header.php';
?>
<main class="page">
  <div class="admin-layout">
    <?php require __DIR__ . '/../../includes/admin_sidebar.php'; ?>
    <section class="panel">
      <h1 class="page-title">회원 관리</h1>
      <p class="page-desc">회원 권한을 변경하거나 계정을 삭제할 수 있습니다.</p>

      <div class="table-wrap">
        <table class="table">
          <thead><tr><th class="num">번호</th><th>아이디</th><th class="col-title">이메일</th><th>권한</th><th>가입일</th><th>관리</th></tr></thead>
          <tbody>
<?php foreach ($members as $m):
    $isSelf  = (int)$m['id'] === (int)$me['id'];
    $toRole  = $m['role'] === 'admin' ? 'member' : 'admin'; ?>
            <tr>
              <td class="num"><?= (int)$m['id'] ?></td>
              <td class="nowrap"><?= e($m['username']) ?><?= $isSelf ? ' <span class="muted small">(나)</span>' : '' ?></td>
              <td class="col-title"><?= e($m['email']) ?></td>
              <td><span class="badge <?= e($m['role']) ?>"><?= $m['role'] === 'admin' ? '관리자' : '일반회원' ?></span></td>
              <td class="nowrap"><?= e(fmt_date($m['created_at'])) ?></td>
              <td>
<?php if ($isSelf): ?>
                <span class="muted small">-</span>
<?php else: ?>
                <div class="row-actions">
                  <form class="inline-form" method="post" action="<?= e(url('admin/members.php?page=' . $pg['page'])) ?>"
                        data-confirm="<?= e($m['username']) ?> 님의 권한을 <?= $toRole === 'admin' ? '관리자' : '일반회원' ?>(으)로 변경할까요?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="role">
                    <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                    <input type="hidden" name="role" value="<?= e($toRole) ?>">
                    <button type="submit" class="btn soft-blue sm">권한 변경</button>
                  </form>
                  <form class="inline-form" method="post" action="<?= e(url('admin/members.php?page=' . $pg['page'])) ?>"
                        data-confirm="<?= e($m['username']) ?> 님을 삭제할까요? 작성한 게시글도 함께 삭제되며 되돌릴 수 없습니다.">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                    <button type="submit" class="btn soft-lavender sm"><?= icon('trash', 14) ?>회원 삭제</button>
                  </form>
                </div>
<?php endif; ?>
              </td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?= render_pagination($pg, 'admin/members.php') ?>
    </section>
  </div>
</main>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
