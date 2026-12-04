# 배포 · 이식 · GitHub 업로드 가이드

## 1. GitHub에 올리기 (WSL Ubuntu 터미널)

### 1.1 올리기 전 점검

`.env`, 로그, DB 비밀번호가 저장소에 들어가지 않는지 확인합니다.

```bash
cd ~/mini-home
git init -b main
git add -A
git status                    # 목록을 눈으로 확인
git ls-files | grep -E '(^|/)\.env$|\.log$'    # 아무것도 출력되지 않아야 함
```

-   `.env`, `config/.env`, `logs/*.log`, `uploads/*`는 `.gitignore`로 제외됩니다.
-   `schema.sql`의 DB 계정 비밀번호(`ChangeMe!2026`)와 `seed.sql`의 관리자 계정(`admin` / `Admin1234!`)은 **공개된 기본값**입니다. 저장소를 공개(Public)로 만들 계획이라면 실제 운영에 이 값을 쓰지 마세요. 처음에는 **Private** 저장소를 권장합니다.

### 1.2 Git 설정과 커밋

```bash
sudo apt install -y git
git config --global user.name "내 이름"
git config --global user.email "github에-등록한-이메일"
git commit -m "Initial commit: Mini Home"
```

### 1.3 GitHub 로그인과 저장소 생성 (GitHub CLI 방법)

```bash
sudo apt install -y gh
gh auth login                 # GitHub.com → HTTPS → 브라우저(또는 코드)로 인증
gh repo create mini-home --private --source=. --remote=origin --push
```

`.github/workflows` 파일 때문에 push가 거부되면(`workflow` 권한 오류) 아래를 실행한 뒤 다시 push합니다.

```bash
gh auth refresh -s workflow
git push -u origin main
```

### 1.4 (대안) 웹에서 저장소를 만든 경우

GitHub 웹에서 빈 저장소(README, .gitignore 추가 안 함)를 만든 뒤:

```bash
git remote add origin https://github.com/<내-계정>/mini-home.git
git push -u origin main
```

비밀번호 대신 **Personal Access Token**(Settings → Developer settings → Tokens, `repo` 및 `workflow` 권한)을 입력해야 합니다.

### 1.5 올라간 뒤 확인

저장소의 **Actions** 탭에서 `CI`가 통과하는지 확인합니다. PHP 문법, `docker-compose.yml`, Docker 이미지 빌드를 자동 검사합니다.

## 2. 다른 PC(Windows)에서 실행하기

### 2.1 준비물 (한 번만)

1.  **Docker Desktop** 설치 (설치 시 *Use WSL 2 based engine* 선택) → 설치 후 재부팅
2.  **Git for Windows** 설치
3.  Docker Desktop 실행 후 왼쪽 아래가 *Engine running*인지 확인

### 2.2 실행 (PowerShell)

```powershell
git clone https://github.com/<내-계정>/mini-home.git
cd mini-home
copy docker.env.example .env
notepad .env                      # DB_ROOT_PASSWORD, DB_PASSWORD 변경 후 저장
docker compose up -d --build
docker compose ps                 # db: healthy, web: running 확인
docker compose exec web php bin/create_admin.php
```

브라우저에서 `http://localhost:8080` 접속. Private 저장소라면 `git clone` 때 GitHub 로그인 창이 뜹니다.

### 2.3 Windows에서 자주 겪는 문제

| 증상 | 해결 |
|---|---|
| `docker: command not found` / 엔진이 꺼져 있음 | Docker Desktop을 먼저 실행하고 *Engine running* 확인 |
| `.env` 관련 `DB_PASSWORD 를 설정하세요` 오류 | `copy docker.env.example .env` 했는지, 파일명이 `.env.txt`가 아닌지 확인 (탐색기에서 확장명 표시 켜기) |
| 8080 포트 충돌 | `.env`에서 `WEB_PORT=8081` 등으로 변경 후 `docker compose up -d` |
| db 컨테이너가 계속 unhealthy | `docker compose logs db` 확인. 비밀번호를 바꿨다면 아래 *초기화* 참고 |
| 쉘 스크립트 오류(`bad interpreter`, `\r`) | `.gitattributes`가 LF를 강제하지만, 이미 CRLF로 받았다면 `git rm -r --cached . && git reset --hard` 로 다시 체크아웃 |
| 한글이 깨지거나 DB 백업이 깨짐 | PowerShell의 `>` 리다이렉션을 쓰지 말고 아래 3장의 `docker compose cp` 방식 사용 |

### 2.4 Docker 없이 Windows에서 실행

XAMPP 방식도 가능합니다. `docs/design-guide.md`의 **23장**을 따르세요.

## 3. 기존 데이터(회원·게시글) 옮기기

저장소에는 코드만 올라가며, **DB 데이터는 Docker 볼륨 안에 있어 Git에 포함되지 않습니다.** 새 PC로 데이터를 옮기려면 백업 파일을 만들어 복원합니다. (아래 명령은 PowerShell과 WSL 모두에서 동작합니다.)

### 3.1 원본 PC에서 백업

```bash
docker compose exec db sh -c 'MYSQL_PWD=$MYSQL_ROOT_PASSWORD mysqldump -uroot mini_home > /tmp/backup.sql'
docker compose cp db:/tmp/backup.sql ./backup.sql
```

`backup.sql`에는 회원 정보와 비밀번호 해시가 들어 있습니다. **Git에 올리지 말고** USB 등으로 직접 옮기세요. (`.gitignore`에 `backup*.sql`이 포함되어 있습니다.)

### 3.2 새 PC에서 복원

먼저 2장대로 `docker compose up -d --build`까지 실행해 둡니다. 이후:

```bash
docker compose cp backup.sql db:/tmp/backup.sql
docker compose exec db sh -c 'MYSQL_PWD=$MYSQL_ROOT_PASSWORD mysql -uroot mini_home < /tmp/backup.sql'
```

복원하면 원본의 회원 계정(관리자 포함)이 그대로 생기므로 `create_admin.php`는 필요 없습니다. 기존 테이블과 충돌하면 먼저 새 PC의 DB를 비우세요(3.3).

### 3.3 DB 처음부터 다시 시작 (초기화)

데이터가 모두 삭제됩니다. `.env`의 DB 비밀번호를 바꾼 경우에도 이 방법이 필요합니다.

```bash
docker compose down -v
docker compose up -d --build
```

## 4. 코드를 수정한 뒤 반영하기

```bash
# 개발 PC
git add -A && git commit -m "변경 내용" && git push

# 서버/다른 PC
git pull
docker compose up -d --build
```

DB 구조(`schema.sql`)를 바꾼 경우에는 `docker/initdb/01-schema.sql`이 **최초 기동 때만** 실행된다는 점에 주의하세요. 이미 운영 중인 DB에는 `ALTER TABLE`을 직접 실행해야 합니다.

## 5. 체크리스트

-   [ ] `.env`의 두 비밀번호를 기본값에서 변경했다
-   [ ] `.env`, `backup*.sql`이 Git에 올라가지 않았다 (`git ls-files`로 확인)
-   [ ] 관리자 계정을 `create_admin.php`로 만들었다
-   [ ] 인터넷에 공개한다면 HTTPS를 적용했다 (프록시 뒤에서는 로그인 시도 제한 IP 처리와 쿠키 `Secure` 설정이 추가로 필요)
-   [ ] 방화벽에서 필요한 포트만 열었다
