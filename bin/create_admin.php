<?php
declare(strict_types=1);

// 관리자 계정 생성 또는 비밀번호 재설정 (터미널 전용)
//   Docker:  docker compose exec web php bin/create_admin.php
//   Ubuntu:  sudo -u www-data php /var/www/mini-home/bin/create_admin.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../includes/db.php';

function ask(string $label, string $default = '', bool $hidden = false): string
{
    echo $label . ($default !== '' ? " [$default]" : '') . ': ';
    $tty = $hidden && stream_isatty(STDIN);
    if ($tty) {
        shell_exec('stty -echo');
    }
    $line = fgets(STDIN);
    if ($tty) {
        shell_exec('stty echo');
        echo "\n";
    }
    $line = trim((string)$line);
    return $line === '' ? $default : $line;
}

function fail(string $msg): never
{
    fwrite(STDERR, "오류: $msg\n");
    exit(1);
}

$username = ask('관리자 아이디', 'admin');
if (!preg_match('/^[A-Za-z0-9_]{4,20}$/', $username)) {
    fail('아이디는 영문, 숫자, 밑줄(_)만 사용해 4~20자여야 합니다.');
}

$pdo  = db();
$stmt = $pdo->prepare('SELECT id, role FROM users WHERE username = ?');
$stmt->execute([$username]);
$existing = $stmt->fetch();

if ($existing) {
    $answer = strtolower(ask("'$username' 계정이 이미 있습니다. 비밀번호를 재설정할까요? (y/N)", 'n'));
    if ($answer !== 'y') {
        fail('취소했습니다.');
    }
}

$email = '';
if (!$existing) {
    $email = ask('이메일');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        fail('올바른 이메일 주소가 아닙니다.');
    }
}

$password = ask('비밀번호 (영문+숫자 8자 이상)', '', true);
$confirm  = ask('비밀번호 확인', '', true);
if ($password !== $confirm) {
    fail('비밀번호 확인이 일치하지 않습니다.');
}
if (strlen($password) < 8 || strlen($password) > 72
    || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
    fail('비밀번호는 영문과 숫자를 포함해 8~72자여야 합니다.');
}

$hash = password_hash($password, PASSWORD_DEFAULT);
if ($existing) {
    $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([$hash, (int)$existing['id']]);
    $pdo->prepare('DELETE FROM login_attempts WHERE username = ?')->execute([$username]);
    echo "'$username' 계정의 비밀번호를 재설정했습니다.\n";
} else {
    try {
        $pdo->prepare('INSERT INTO users (username, password_hash, email, role) VALUES (?, ?, ?, ?)')
            ->execute([$username, $hash, $email, 'admin']);
    } catch (PDOException $e) {
        fail($e->getCode() === '23000' ? '이미 사용 중인 이메일입니다.' : '저장 중 문제가 발생했습니다.');
    }
    echo "관리자 계정 '$username' 을(를) 만들었습니다.\n";
}
