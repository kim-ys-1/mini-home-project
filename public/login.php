<?php
require __DIR__ . '/../includes/bootstrap.php';

if (is_logged_in()) {
    redirect('index.php');
}

$error    = '';
$username = '';

if (is_post()) {
    csrf_verify();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $ip       = client_ip();

    if ($username === '' || $password === '') {
        $error = '아이디와 비밀번호를 모두 입력해 주세요.';
    } elseif (is_login_locked($ip, $username)) {
        $error = '로그인 시도가 너무 많습니다. ' . LOGIN_LOCK_MINUTES . '분 뒤에 다시 시도해 주세요.';
        log_security(null, '로그인 차단(시도 횟수 초과): ' . mb_substr($username, 0, 20));
    } else {
        $stmt = db()->prepare('SELECT id, password_hash FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // 아이디가 없어도 해시 검증을 수행해 응답 시간 차이로 아이디 존재 여부가 드러나지 않게 함
        $ok = password_verify($password, $user['password_hash'] ?? DUMMY_HASH) && $user;

        if ($ok) {
            clear_login_attempts($ip, $username);
            session_regenerate_id(true); // 세션 고정 공격 방지
            $_SESSION['user_id'] = (int)$user['id'];
            log_security((int)$user['id'], '로그인 성공');
            flash('success', '로그인되었습니다.');
            redirect('index.php');
        }

        record_login_attempt($ip, $username);
        log_security(null, '로그인 실패: ' . mb_substr($username, 0, 20));
        // 아이디/비밀번호 중 무엇이 틀렸는지 알려주지 않음
        $error = '아이디 또는 비밀번호가 올바르지 않습니다.';
    }
}

$pageTitle  = '로그인';
$pageCss    = ['pages/auth.css'];
require __DIR__ . '/../includes/header.php';
?>
<main class="page narrow">
  <section class="panel">
    <div class="card auth-card">
      <div class="auth-head">
        <span class="ico"><?= icon('lock', 26) ?></span>
        <h1 class="page-title">로그인</h1>
        <p class="page-desc">Mini Home에 다시 오신 것을 환영합니다.</p>
      </div>

<?php if ($error): ?>
      <div class="form-error" role="alert"><?= icon('alert-circle', 16) ?><span><?= e($error) ?></span></div>
<?php endif; ?>

      <form method="post" action="<?= e(url('login.php')) ?>" autocomplete="on">
        <?= csrf_field() ?>
        <div class="field">
          <label for="username">아이디</label>
          <div class="input-wrap">
            <?= icon('user', 16) ?>
            <input class="input" type="text" id="username" name="username" value="<?= e($username) ?>" placeholder="아이디를 입력하세요" maxlength="20" autocomplete="username" required>
          </div>
        </div>
        <div class="field">
          <label for="password">비밀번호</label>
          <div class="input-wrap">
            <?= icon('lock', 16) ?>
            <input class="input" type="password" id="password" name="password" placeholder="비밀번호를 입력하세요" maxlength="72" autocomplete="current-password" required>
          </div>
        </div>
        <button type="submit" class="btn primary block">로그인</button>
        <a class="btn secondary block" href="<?= e(url('register.php')) ?>">회원가입</a>
      </form>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
