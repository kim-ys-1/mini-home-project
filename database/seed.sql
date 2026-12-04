-- 초기 데이터 (schema.sql 실행 후 실행)
USE mini_home;

-- 관리자 계정: admin / Admin1234!   ※ 로그인 후 반드시 비밀번호를 바꾸세요.
INSERT INTO users (username, password_hash, email, role) VALUES
('admin', '$2y$12$Y.aY2zCV1ZxuW3rIT791.OPm8DU1aF/gvsBOgdbdozjzw2mVkYWnu', 'admin@example.com', 'admin');

INSERT INTO posts (user_id, title, content) VALUES
(1, 'Mini Home에 오신 것을 환영합니다', '자유롭게 글을 남겨 주세요.
회원가입 후 게시판에 글을 작성할 수 있습니다.'),
(1, '게시판 이용 안내', '서로를 존중하는 말로 대화해 주세요.
부적절한 게시글은 관리자가 삭제할 수 있습니다.');

INSERT INTO guestbook (user_id, name, message) VALUES
(1, 'admin', '방명록을 열었습니다. 편하게 한마디 남겨 주세요!');
