<?php
require __DIR__ . '/../includes/bootstrap.php';

if (is_logged_in()) {
    redirect('index.php');
}

$errors = [];

if (is_post()) {
    csrf_verify();
    $username = trim((string)($_POST['username'] ?? ''));
    $email    = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirm  = (string)($_POST['password_confirm'] ?? '');

    // 서버 측 입력값 검증 (브라우저 검증은 보조용)
    if (!preg_match('/^[A-Za-z0-9_]{4,20}$/', $username)) {
        $errors[] = '아이디는 영문, 숫자, 밑줄(_)만 사용해 4~20자로 입력해 주세요.';
    }
    if (strlen($password) < 8 || strlen($password) > 72
        || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
        $errors[] = '비밀번호는 영문과 숫자를 포함해 8~72자로 입력해 주세요.';
    }
    if ($password !== $confirm) {
        $errors[] = '비밀번호 확인이 일치하지 않습니다.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $errors[] = '올바른 이메일 주소를 입력해 주세요.';
    }

    if (!$errors) {
        try {
            $stmt = db()->prepare('INSERT INTO users (username, password_hash, email) VALUES (?, ?, ?)');
            $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $email]);
            log_security((int)db()->lastInsertId(), '회원가입');
            flash('success', '회원가입이 완료되었습니다. 로그인해 주세요.');
            redirect('login.php');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') { // UNIQUE 중복
                $errors[] = '이미 사용 중인 아이디 또는 이메일입니다.';
            } else {
                error_log('회원가입 오류: ' . $e->getMessage());
                $errors[] = '처리 중 문제가 발생했습니다. 잠시 후 다시 시도해 주세요.';
            }
        }
    }
}

$pageTitle = '회원가입';
$pageCss   = ['pages/auth.css'];
require __DIR__ . '/../includes/header.php';
?>
<main class="page narrow">
  <section class="panel">
    <div class="card auth-card">
      <div class="auth-head">
        <span class="ico"><?= icon('user-plus', 26) ?></span>
        <h1 class="page-title">회원가입</h1>
        <p class="page-desc">몇 가지 정보만 입력하면 바로 시작할 수 있어요.</p>
      </div>

<?php if ($errors): ?>
      <div class="form-error" role="alert">
        <?= icon('alert-circle', 16) ?>
        <ul><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
      </div>
<?php endif; ?>

      <form method="post" action="<?= e(url('register.php')) ?>">
        <?= csrf_field() ?>
        <div class="field">
          <label for="username">아이디</label>
          <div class="input-wrap">
            <?= icon('user', 16) ?>
            <input class="input" type="text" id="username" name="username" value="<?= old('username') ?>" placeholder="영문·숫자 4~20자" maxlength="20" autocomplete="username" required>
          </div>
        </div>
        <div class="field">
          <label for="password">비밀번호</label>
          <div class="input-wrap">
            <?= icon('lock', 16) ?>
            <input class="input" type="password" id="password" name="password" placeholder="영문+숫자 8자 이상" maxlength="72" autocomplete="new-password" required>
          </div>
        </div>
        <div class="field">
          <label for="password_confirm">비밀번호 확인</label>
          <div class="input-wrap">
            <?= icon('lock', 16) ?>
            <input class="input" type="password" id="password_confirm" name="password_confirm" placeholder="비밀번호를 한 번 더 입력" maxlength="72" autocomplete="new-password" required>
          </div>
        </div>
        <div class="field">
          <label for="email">이메일</label>
          <div class="input-wrap">
            <?= icon('mail', 16) ?>
            <input class="input" type="email" id="email" name="email" value="<?= old('email') ?>" placeholder="example@email.com" maxlength="100" autocomplete="email" required>
          </div>
        </div>
        <button type="submit" class="btn primary block">가입하기</button>
        <a class="btn secondary block" href="<?= e(url('login.php')) ?>">이미 계정이 있어요</a>
      </form>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
