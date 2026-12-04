<?php
declare(strict_types=1);

// MySQL 연결 (PDO, prepared statement 전용)
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    try {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    } catch (PDOException $e) {
        // 상세 오류(서버 경로, 계정 정보)는 화면에 노출하지 않고 로그에만 기록
        error_log('DB 연결 실패: ' . $e->getMessage());
        http_response_code(500);
        exit('데이터베이스에 연결할 수 없습니다. 잠시 후 다시 시도해 주세요.');
    }
    return $pdo;
}
