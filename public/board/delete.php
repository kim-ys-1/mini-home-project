<?php
require __DIR__ . '/../../includes/bootstrap.php';
require_login();

// 삭제는 POST + CSRF 토큰으로만 처리합니다 (링크 클릭만으로 삭제되지 않도록)
if (!is_post()) {
    redirect('board/list.php');
}
csrf_verify();

$me   = current_user();
$id   = post_int('id');
$stmt = db()->prepare('SELECT id, user_id, title FROM posts WHERE id = ?');
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) {
    abort(404, '이미 삭제되었거나 존재하지 않는 게시글입니다.');
}
if ($me['role'] !== 'admin' && (int)$post['user_id'] !== (int)$me['id']) {
    log_security((int)$me['id'], '타인 게시글 삭제 시도: post#' . $id);
    abort(403, '본인이 작성한 글만 삭제할 수 있습니다.');
}

db()->prepare('DELETE FROM posts WHERE id = ?')->execute([$id]);
log_security((int)$me['id'], '게시글 삭제: post#' . $id . ' ' . mb_substr($post['title'], 0, 30));
flash('success', '게시글이 삭제되었습니다.');
redirect('board/list.php');
