<?php
declare(strict_types=1);

// 로그인 시도 제한 (무차별 대입 공격 방지)
function is_login_locked(string $ip, string $username): bool
{
    $since = 'attempted_at > (NOW() - INTERVAL ' . (int)LOGIN_LOCK_MINUTES . ' MINUTE)';

    $stmt = db()->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND username = ? AND $since");
    $stmt->execute([$ip, $username]);
    if ((int)$stmt->fetchColumn() >= LOGIN_MAX_ATTEMPTS) {
        return true;
    }

    $stmt = db()->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND $since");
    $stmt->execute([$ip]);
    return (int)$stmt->fetchColumn() >= LOGIN_IP_MAX;
}

function record_login_attempt(string $ip, string $username): void
{
    $stmt = db()->prepare('INSERT INTO login_attempts (ip, username) VALUES (?, ?)');
    $stmt->execute([$ip, mb_substr($username, 0, 50)]);
    // 하루 지난 기록은 가끔씩 정리
    if (random_int(1, 20) === 1) {
        db()->exec('DELETE FROM login_attempts WHERE attempted_at < (NOW() - INTERVAL 1 DAY)');
    }
}

function clear_login_attempts(string $ip, string $username): void
{
    $stmt = db()->prepare('DELETE FROM login_attempts WHERE ip = ? AND username = ?');
    $stmt->execute([$ip, $username]);
}
