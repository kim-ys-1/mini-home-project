# Mini Home 홈페이지 디자인 가이드

> 첨부된 참고 화면에서 사진·일러스트 자체는 제외하고,
> 레이아웃·색상·컴포넌트·타이포그래피·UX를 정리한 구현 기준입니다.
>
> 색상값과 크기는 참고 이미지의 인상을 재현하기 위한 **근사
> 권장값**이며, 원본 CSS에서 추출한 값은 아닙니다.

## 1. 전체 디자인 콘셉트

-   **스타일:** Soft UI + Glassmorphism
-   **분위기:** 밝고 부드러우며 친근한 느낌
-   **기본 색상:** 파스텔 블루
-   **보조 색상:** 라벤더, 연보라, 화이트
-   **강조 색상:** 선명한 블루와 퍼플
-   **레이아웃:** 카드 기반 대시보드형
-   **모서리:** 둥근 라운드 형태
-   **그림자:** 은은하고 넓게 퍼지는 그림자
-   **콘텐츠 배치:** 여백을 활용한 독립형 패널
-   **인터페이스:** 직관적인 아이콘과 텍스트 조합

핵심은 전체 화면에 동일한 디자인 규칙을 적용하면서 페이지마다 기능에
맞게 카드와 패널을 배치하는 것입니다.

## 2. 전체 레이아웃

화면은 다음과 같은 독립적인 UI 영역으로 구성합니다.

  구역   구성 요소          주요 역할
  ------ ------------------ --------------------------------------
  1      홈페이지           서비스 소개 및 주요 메뉴
  2      로그인 페이지      회원 로그인
  3      회원가입 페이지    신규 회원 등록
  4      게시판 목록        게시글 목록 및 검색
  5      게시글 작성/수정   게시글 작성 및 편집
  6      관리자 페이지      회원 및 게시글 관리
  7      방명록 페이지      방문자 메시지 작성 및 확인
  8      공통 UI            헤더, 버튼, 입력창, 표, 페이지네이션

### 레이아웃 원칙

-   각 페이지를 독립적인 큰 컨테이너로 구분합니다.
-   컨테이너 사이에 일정한 간격을 둡니다.
-   컨테이너 외곽선은 얇게 처리합니다.
-   내부에는 흰색 또는 반투명 카드를 배치합니다.
-   내부 콘텐츠의 좌우 여백을 충분히 확보합니다.
-   화면 크기에 따라 카드의 너비와 높이를 조절합니다.
-   관리자, 게시판, 방명록처럼 정보량이 많은 페이지도 동일한 카드
    스타일을 사용합니다.

## 3. 배경색 및 색상 시스템

전체적으로 차가운 계열의 밝은 색상을 사용합니다.

### 3.1 기본 색상 팔레트

아래 값은 참고 화면을 바탕으로 한 구현용 근사값입니다.

  용도            색상 코드   설명
  --------------- ----------- -------------
  전체 배경       `#EAF4FF`   파스텔 블루
  컨테이너 배경   `#DCEBFF`   연한 블루
  카드 배경       `#FFFFFF`   흰색
  주요 버튼       `#6857E8`   퍼플
  보조 블루       `#AFC9FF`   연한 블루
  보조 라벤더     `#E7E3FF`   연보라
  기본 글자       `#263653`   네이비

### 3.2 색상 적용 규칙

  적용 위치            색상 방향
  -------------------- --------------------------
  웹사이트 전체 배경   연한 파스텔 블루
  큰 페이지 컨테이너   블루와 라벤더 그라데이션
  내부 콘텐츠 카드     흰색
  검색창               흰색 또는 아주 연한 블루
  입력창               흰색
  기본 버튼            퍼플
  보조 버튼            연한 블루
  활성 메뉴            블루 또는 퍼플
  테이블 헤더          연한 블루그레이
  비활성 요소          연한 회색 또는 라벤더

### 3.3 그라데이션 예시

``` css
background: linear-gradient(
    135deg,
    #EAF4FF,
    #DCEBFF,
    #EEE9FF
);
```

모든 요소에 그라데이션을 적용하지 않습니다. 큰 배경이나 주요 버튼에
제한적으로 적용하고, 내부 콘텐츠는 흰색을 유지합니다.

## 4. 컨테이너 및 카드 디자인

### 4.1 외부 컨테이너

-   배경: 반투명 파스텔 블루
-   테두리: 연한 블루
-   모서리: 약 `14~18px`
-   그림자: 넓고 부드럽게
-   내부 여백: 약 `14~22px`

``` css
.panel {
    background: rgba(220, 235, 255, 0.78);
    border: 1px solid rgba(160, 190, 235, 0.55);
    border-radius: 16px;
    box-shadow: 0 4px 12px rgba(80, 120, 180, 0.12);
    padding: 18px;
}
```

### 4.2 내부 카드

-   배경: 흰색 또는 반투명 흰색
-   테두리: 거의 보이지 않는 연한 블루
-   모서리: `12~16px`
-   그림자: 아주 약하게
-   카드 사이 간격: `10~16px`

``` css
.card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid #E5EBF8;
    border-radius: 14px;
    box-shadow: 0 5px 15px rgba(80, 100, 160, 0.08);
    padding: 16px;
}
```

### 4.3 Glassmorphism 효과

``` css
.glass {
    background: rgba(255, 255, 255, 0.65);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.7);
}
```

가독성을 위해 게시판 표나 로그인 입력창은 불투명한 흰색에 가깝게
유지합니다.

## 5. 버튼 디자인

버튼은 네 가지 종류로 구분합니다.

### 5.1 주요 버튼 (Primary)

예: 로그인, 회원가입, 등록하기

-   퍼플 계열 배경
-   흰색 글자
-   `10~13px` 라운드
-   높이 약 `40~46px`
-   기능에 따라 너비 조정
-   hover 시 약간 어두워지거나 밝아지는 효과

### 5.2 보조 버튼 (Secondary)

예: 취소, 아이디 찾기

-   흰색 또는 아주 연한 블루
-   얇은 테두리
-   짙은 네이비 글자
-   주요 버튼보다 시각적 강조를 약하게 설정

### 5.3 관리 버튼

예: 권한 변경, 삭제

-   작고 간결하게 구성
-   권한 변경은 연한 블루 계열
-   삭제는 연한 라벤더 계열 등으로 구분
-   버튼 색상만으로 위험 동작을 오해하지 않도록 텍스트도 명확하게 표시

### 5.4 페이지네이션 버튼

-   정사각형에 가까운 버튼
-   활성 페이지는 퍼플 배경과 흰색 글자
-   비활성 페이지는 흰색 배경
-   좌우 이동 버튼을 별도로 구분

## 6. 입력창 및 검색창 디자인

로그인, 회원가입, 게시글 작성, 검색창은 동일한 디자인 규칙을 적용합니다.

### 6.1 일반 입력창

``` css
.input {
    width: 100%;
    height: 42px;
    padding: 0 14px;
    background: #FFFFFF;
    border: 1px solid #DDE4F3;
    border-radius: 10px;
    font-size: 13px;
    color: #263653;
    outline: none;
    transition: 0.2s;
}
```

### 6.2 포커스 효과

``` css
.input:focus {
    border-color: #8174EF;
    box-shadow: 0 0 0 3px rgba(104, 87, 232, 0.10);
}
```

### 6.3 입력창 내부 아이콘

-   아이디: 사용자 아이콘
-   비밀번호: 자물쇠 아이콘
-   이메일: 편지 아이콘
-   검색: 돋보기 아이콘

아이콘은 입력창 왼쪽에 배치하고 안내 문구는 오른쪽에 배치합니다.

### 6.4 게시글 내용 입력창

  항목            권장 크기
  --------------- -----------------
  제목 입력창     `40~44px`
  내용 입력창     `110~150px`
  입력창 라운드   `9~11px`
  글자 크기       `13~14px`
  테두리          연한 블루그레이

## 7. 표(Table) 디자인

게시판과 관리자 회원 목록에서 사용하는 표는 다음 규칙을 따릅니다.

### 7.1 표 전체

-   배경: 흰색
-   외곽 테두리: 연한 블루
-   모서리: `9~12px`
-   가로 구분선: 얇은 연한 회색
-   세로 구분선: 최소화
-   행 높이: 약 `28~38px`

### 7.2 테이블 헤더

``` css
.table thead {
    background: #F1F4FC;
}

.table th {
    color: #263653;
    font-size: 12px;
    font-weight: 700;
    padding: 10px;
    border-bottom: 1px solid #DDE4F3;
}
```

### 7.3 테이블 본문

``` css
.table td {
    padding: 9px 10px;
    font-size: 12px;
    color: #283653;
    border-bottom: 1px solid #E9EDF6;
}
```

### 7.4 행 hover

``` css
.table tbody tr:hover {
    background: #F6F8FF;
}
```

### 7.5 관리자 권한 표시

-   관리자: 연한 블루 배경과 진한 블루 글자
-   일반회원: 연한 그린 배경과 진한 그린 글자

권한을 색상으로 구분하면 관리자가 회원 상태를 쉽게 파악할 수 있습니다.

## 8. 폰트 및 타이포그래피

둥글고 깔끔한 고딕 계열 글꼴을 사용합니다.

### 권장 폰트

1.  **Pretendard:** 본문, 메뉴, 버튼, 표 등 전체 UI에 추천
2.  **Noto Sans KR:** 한글 가독성이 좋은 기본 UI 폰트
3.  **SUIT:** 현대적인 웹서비스에 적합

### 폰트 크기 체계

  요소            권장 크기 굵기
  ------------- ----------- ------
  메인 제목       `26~32px` 700
  페이지 제목     `19~22px` 700
  카드 제목       `15~17px` 700
  메뉴            `13~14px` 600
  일반 본문       `13~14px` 400
  표 내용         `12~13px` 400
  안내 문구       `11~12px` 400
  보조 날짜       `10~11px` 400

기본 글자색은 완전한 검정보다 네이비 계열을 권장합니다.

``` css
color: #263653;
```

## 9. 아이콘 디자인

아이콘은 둥글고 직관적인 형태를 사용합니다.

  기능       아이콘
  ---------- -------------
  홈         홈
  게시판     말풍선
  회원       사람
  로그인     자물쇠
  회원가입   사용자 추가
  검색       돋보기
  글쓰기     펜
  삭제       휴지통
  공지사항   확성기
  방명록     편지
  통계       막대그래프
  로그아웃   나가기

권장 아이콘 라이브러리:

-   Lucide Icons
-   Font Awesome

가능하면 한 라이브러리로 통일합니다.

-   일반 메뉴: `16~18px`
-   카드 제목: `18~22px`
-   주요 기능 강조: `24~30px`

## 10. 상단 내비게이션 디자인

상단 메뉴는 모든 페이지에서 공통으로 사용하는 영역입니다.

### 구성

-   왼쪽: 로고 및 홈페이지 이름
-   중앙: 주요 메뉴
-   오른쪽: 검색, 로그인, 회원가입 또는 프로필

### 디자인 규칙

1.  흰색 또는 반투명 흰색 배경
2.  하단에 얇은 구분선
3.  메뉴 간격 일정하게 유지
4.  현재 페이지 메뉴는 퍼플 또는 블루로 표시
5.  활성 메뉴 아래에 작은 밑줄 표시
6.  로고와 메뉴는 세로 중앙 정렬

``` css
.navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 62px;
    padding: 0 24px;
    background: rgba(255, 255, 255, 0.9);
    border-bottom: 1px solid #E4EAF6;
}
```

## 11. 페이지별 UX 구성

  -----------------------------------------------------------------------
  페이지                  UX 특징                 핵심 요소
  ----------------------- ----------------------- -----------------------
  홈페이지                주요 기능으로 빠르게    메뉴, 기능 카드, 최근
                          이동                    게시글

  로그인                  로그인 절차를 단순화    아이디, 비밀번호,
                                                  로그인

  회원가입                순차적으로 정보 입력    아이디, 비밀번호,
                                                  비밀번호 확인, 이메일

  게시판                  목록 확인과 글쓰기를    검색, 글쓰기, 표,
                          빠르게 연결             페이지네이션

  글쓰기                  작성에 집중할 수 있는   제목, 내용, 글자 수,
                          구조                    등록

  관리자                  여러 관리 기능을 한곳에 사이드바, 회원 목록,
                          배치                    관리 버튼

  방명록                  메시지 작성과 확인을    작성 입력창, 등록, 목록
                          간단하게                
  -----------------------------------------------------------------------

### UX 핵심 원칙

1.  **일관성:** 모든 페이지에서 버튼, 입력창, 제목, 카드 디자인을
    통일합니다.
2.  **정보 계층:** 페이지 제목 → 기능 설명 → 입력 및 목록 → 실행 버튼
    순서로 배치합니다.
3.  **기능 접근성:** 자주 사용하는 기능은 상단이나 눈에 잘 띄는 위치에
    배치합니다.
4.  **피드백:** 등록 성공, 삭제 확인, 로그인 실패, 입력 오류를 명확하게
    안내합니다.
5.  **반응형:** 데스크톱에서는 여러 패널을 나란히 배치하고 모바일에서는
    한 열로 쌓습니다.

## 12. 테두리, 그림자, 간격 세부 규칙

  요소             권장 설정
  ---------------- -----------------------
  큰 패널 테두리   `1px solid` 연한 블루
  카드 테두리      `1px solid` 연한 회색
  입력창 테두리    `1px solid #DDE4F3`
  표 가로선        `1px solid #E9EDF6`
  카드 모서리      `12~16px`
  버튼 모서리      `9~12px`
  입력창 모서리    `9~10px`
  패널 모서리      `14~18px`
  패널 간격        `12~18px`
  카드 내부 여백   `14~20px`
  입력창 간격      `8~12px`

### 그림자 예시

``` css
box-shadow: 0 4px 14px rgba(90, 120, 180, 0.10);
```

그림자는 강하게 주지 않습니다. 카드가 배경에서 살짝 떠 있는 정도로
표현합니다.

## 13. 최종 디자인 시스템 요약

### Color

-   전체 배경: `#EAF4FF`
-   컨테이너: `#DCEBFF`
-   카드: `#FFFFFF`
-   주요 버튼: `#6857E8`
-   보조 블루: `#AFC9FF`
-   라벤더: `#E7E3FF`
-   기본 글자: `#263653`

### Typography

-   Pretendard 우선 사용
-   네이비 기본 글자색
-   제목은 굵게, 본문은 보통 굵기로 설정

### Layout

-   카드 기반 구성
-   공통 내비게이션
-   큰 패널과 내부 카드 분리
-   반응형 그리드

### Components

-   Primary / Secondary 버튼
-   라운드 입력창
-   아이콘이 있는 메뉴
-   얇은 테이블 구분선
-   페이지네이션
-   상태 표시 배지

### Visual Effects

-   Soft Glassmorphism
-   부드러운 그림자
-   반투명 배경
-   얇은 테두리
-   은은한 블루·퍼플 그라데이션

### UX

-   직관적인 메뉴
-   통일된 버튼
-   명확한 오류 메시지
-   쉬운 페이지 이동
-   모바일 대응

## 14. 실제 구현 우선순위

  우선순위   작업                            중요도
  ---------- ------------------------------- -----------
  1          전체 배경 및 색상 시스템 통일   매우 높음
  2          공통 컨테이너 및 카드 디자인    매우 높음
  3          상단 내비게이션 통일            매우 높음
  4          버튼 및 입력창 통일             매우 높음
  5          게시판과 관리자 표 디자인       매우 높음
  6          폰트 및 아이콘 통일             높음
  7          hover 및 focus 효과             높음
  8          모바일 반응형                   높음
  9          성공·실패 안내 및 인터랙션      높음

## 15. 기술 스택 및 개발 환경

HTML, CSS는 MySQL에 직접 연결할 수 없으므로 중간에 서버 언어(PHP)를 둡니다.

| 계층 | 기술 | 역할 |
|---|---|---|
| 화면 | HTML, CSS, JavaScript | 레이아웃, 디자인, 간단한 상호작용 |
| 서버 | PHP 8.x | 페이지 생성, 로그인 처리, 권한 검사 |
| 데이터베이스 | MySQL (MariaDB) | 회원, 게시글, 방명록, 로그 저장 |
| 웹 서버 | Apache | 요청 처리, 접근 제한 |
| 개발 환경 | XAMPP | Apache + PHP + MySQL 통합 설치 |

## 16. 디렉토리 구조

`mini-home/` 폴더를 XAMPP의 `htdocs` 안에 두고, **웹에 공개되는 폴더는 `public/` 하나로 제한**합니다.

``` text
mini-home/
├─ public/                    ← 웹 루트 (공개)
│  ├─ index.php               홈페이지
│  ├─ login.php               로그인
│  ├─ register.php            회원가입
│  ├─ logout.php              로그아웃
│  ├─ guestbook.php           방명록
│  ├─ board/
│  │  ├─ list.php             게시판 목록·검색
│  │  ├─ view.php             게시글 상세
│  │  ├─ write.php            글쓰기·수정
│  │  └─ delete.php           글 삭제
│  ├─ admin/
│  │  ├─ index.php            관리자 대시보드
│  │  ├─ members.php          회원 관리
│  │  └─ posts.php            게시글 관리
│  ├─ assets/
│  │  ├─ css/
│  │  │  ├─ variables.css     색상·간격·그림자 토큰
│  │  │  ├─ base.css          리셋, 폰트, 기본 레이아웃
│  │  │  ├─ components.css    버튼, 입력창, 표, 카드, 배지
│  │  │  └─ pages/            페이지별 CSS
│  │  ├─ js/
│  │  │  ├─ common.js         내비게이션, 토스트
│  │  │  └─ pages/            페이지별 JS
│  │  ├─ icons/
│  │  └─ fonts/
│  └─ .htaccess               접근 제한, 보안 헤더
│
├─ includes/                  ← 공통 PHP (웹 직접 접근 차단)
│  ├─ bootstrap.php           모든 페이지가 가장 먼저 불러오는 파일 (설정·세션·보안 헤더)
│  ├─ header.php              <body> 시작 + 상단 내비게이션
│  ├─ footer.php              푸터 + </body>
│  ├─ admin_sidebar.php       관리자 페이지 공통 사이드바
│  ├─ toast.php               성공·오류 안내 영역
│  ├─ db.php                  MySQL 연결 (PDO)
│  ├─ auth.php                로그인 여부 확인
│  ├─ admin_only.php          관리자 권한 확인
│  ├─ csrf.php                CSRF 토큰 생성·검증
│  ├─ rate_limit.php          로그인 시도 제한
│  └─ functions.php           escape(), validate() 등 공통 함수
│
├─ config/
│  ├─ config.php              세션·보안·사이트 설정
│  └─ .env                    DB 계정, 비밀값 (Git 제외)
│
├─ database/
│  ├─ schema.sql              테이블 생성
│  └─ seed.sql                초기 데이터 (관리자 계정 등)
│
├─ uploads/                   업로드 파일 (public 밖에 보관)
├─ logs/                      접속·오류·보안 로그
├─ bin/                       터미널 전용 도구 (create_admin.php)
├─ docker/                    Docker 설정 (apache, php, initdb)
├─ Dockerfile                 웹 컨테이너 이미지 (PHP 8.3 + Apache)
├─ docker-compose.yml         web + db 컨테이너 구성
├─ docker.env.example         Docker용 비밀번호·포트 설정 예시
├─ .gitignore
└─ README.md
```

## 17. 구성 계층별 역할

| 계층 | 위치 | 역할 | 디자인 가이드 연결 |
|---|---|---|---|
| 프레젠테이션 | `public/assets/css` | 색상, 카드, 버튼, 표 스타일 | 3~9장 |
| 페이지 | `public/*.php` | 각 화면의 본문(`<main>`) 구성 | 11장 |
| 공통 레이아웃 | `includes/header.php`, `footer.php` | `<body>` 시작, 내비게이션, 푸터 | 10장 |
| 로직·보안 | `includes/auth.php` 외 | 인증, 권한, CSRF, 입력 검증 | 21장 |
| 데이터 | `includes/db.php`, `database/` | MySQL 연결, 테이블 정의 | 20장 |
| 설정 | `config/` | 세션, DB 계정, 비밀값 | 21장 |
| 저장소 | `uploads/`, `logs/` | 업로드 파일, 보안 기록 | 21장 |

### 계층 규칙

-   `public/` 밖의 폴더(`includes`, `config`, `database`, `logs`, `uploads`)는 URL로 직접 접근할 수 없어야 합니다.
-   각 페이지는 공통 파일을 불러와 사용하고, 같은 코드를 복사하지 않습니다.
-   색상, 간격, 그림자는 `variables.css`에서만 정의합니다.

## 18. `<body>` 영역 구성

### 18.1 공통 영역

``` html
<body>
  <header class="navbar">…</header>      <!-- includes/header.php -->
  <main class="page">…</main>            <!-- 페이지별 내용 -->
  <div id="toast" class="toast-area"></div>   <!-- includes/toast.php -->
  <footer>…</footer>                     <!-- includes/footer.php -->
</body>
```

| 영역 | 구성 | 설명 |
|---|---|---|
| `header` | 로고, 주요 메뉴, 검색, 로그인·프로필 | 현재 메뉴는 퍼플 + 밑줄 (10장) |
| `main` | 큰 패널 + 내부 카드 | 페이지마다 달라지는 영역 |
| `toast` | 성공, 오류, 삭제 확인 | UX 피드백 원칙 (11장) |
| `footer` | 저작권, 간단한 링크 | 선택 사항 |

### 18.2 페이지별 `<main>` 구성

| 페이지 | 파일 | `<main>` 구성 요소 |
|---|---|---|
| 홈페이지 | `index.php` | 소개 히어로 카드 → 기능 바로가기 카드 → 최근 게시글 카드 |
| 로그인 | `login.php` | 중앙 카드: 아이디, 비밀번호, 로그인(Primary), 아이디 찾기(Secondary) |
| 회원가입 | `register.php` | 중앙 카드: 아이디, 비밀번호, 비밀번호 확인, 이메일, 가입 버튼 |
| 게시판 | `board/list.php` | 페이지 제목 → 검색창 + 글쓰기 버튼 → 표 → 페이지네이션 |
| 게시글 상세 | `board/view.php` | 제목·작성자·날짜 → 본문 카드 → 수정·삭제·목록 버튼 |
| 글쓰기 | `board/write.php` | 제목 입력 → 내용 입력 → 글자 수 → 취소·등록 버튼 |
| 관리자 | `admin/*.php` | 사이드바 + 회원·게시글 표 + 권한 변경·삭제 버튼 |
| 방명록 | `guestbook.php` | 작성 카드(입력창 + 등록) → 메시지 목록 카드 |

### 18.3 페이지 기본 뼈대

``` php
<?php
require '../includes/db.php';
require '../includes/auth.php';
include '../includes/header.php';
?>
<main class="page">
  <section class="panel">
    <h1 class="page-title">페이지 제목</h1>
    <p class="page-desc">기능 설명</p>

    <div class="card">입력창 / 표 / 목록</div>

    <div class="actions">
      <button class="btn secondary">취소</button>
      <button class="btn primary">등록하기</button>
    </div>
  </section>
</main>
<?php include '../includes/footer.php'; ?>
```

정보 계층은 **페이지 제목 → 기능 설명 → 입력·목록 → 실행 버튼** 순서를 따릅니다.

## 19. 공통 include 파일 구성

| 파일 | 포함 내용 |
|---|---|
| `bootstrap.php` | 설정 로드 → 세션 시작(보안 쿠키) → 보안 헤더(CSP 등) → 아래 공통 파일 로드. 모든 페이지 첫 줄에서 `require` |
| `admin_sidebar.php` | 관리자 페이지 공통 사이드바 (대시보드·회원 관리·게시글 관리) |
| `header.php` | `<head>`(CSS 로드, 폰트), `<body>` 시작, 내비게이션, 로그인 상태별 메뉴 |
| `footer.php` | 푸터, JS 로드, `</body>` |
| `toast.php` | 세션에 저장된 성공·오류 메시지 출력 |
| `db.php` | PDO로 MySQL 연결, 오류 시 상세 정보 숨김 |
| `auth.php` | `current_user()`, `is_admin()`, `require_login()` 제공 (미로그인 시 `login.php`로 이동) |
| `admin_only.php` | 관리자 페이지에서 `require` 하면 즉시 `role = admin`을 검증하고, 아니면 403 처리 |
| `csrf.php` | 토큰 생성(`csrf_token()`)과 검증(`csrf_verify()`) |
| `rate_limit.php` | 로그인 실패 횟수 확인 및 일시 차단 |
| `functions.php` | `e()`(이스케이프), 입력값 검증, 날짜 포맷, 페이지네이션 계산 |

## 20. 데이터베이스(MySQL) 설계

### 20.1 테이블 구성

| 테이블 | 주요 컬럼 | 설명 |
|---|---|---|
| `users` | id, username, password_hash, email, role, created_at | 회원 정보 (`role`: admin / member) |
| `posts` | id, user_id, title, content, views, created_at, updated_at | 게시글 |
| `guestbook` | id, user_id(nullable), name, message, created_at | 방명록 메시지 |
| `login_attempts` | id, ip, username, attempted_at | 로그인 시도 기록 |
| `security_logs` | id, user_id, action, ip, created_at | 권한 변경, 삭제 등 보안 이력 |

### 20.2 관계

``` text
users (1) ──< posts (N)
users (1) ──< guestbook (N)     ※ 비회원 작성 허용 시 user_id는 NULL
users (1) ──< security_logs (N)
```

### 20.3 설계 규칙

-   문자셋은 `utf8mb4`, 정렬 규칙은 `utf8mb4_unicode_ci`를 사용합니다.
-   `username`, `email`은 `UNIQUE`로 설정합니다.
-   `posts.user_id`에는 외래키를 설정합니다.
-   앱 전용 DB 계정을 만들고 필요한 권한(SELECT, INSERT, UPDATE, DELETE)만 부여합니다. root 계정은 사용하지 않습니다.

## 21. 홈페이지 보안 기능

| 보안 기능 | 구현 위치 | 방법 |
|---|---|---|
| 비밀번호 보호 | `register.php`, `login.php` | `password_hash()`로 저장, `password_verify()`로 확인 |
| SQL Injection 방지 | 모든 DB 쿼리 | PDO prepared statement만 사용 |
| XSS 방지 | 게시글·방명록 출력부 | `htmlspecialchars()`로 이스케이프 |
| CSRF 방지 | 모든 POST 폼 | `csrf.php` 토큰 삽입 및 검증 |
| 세션 보안 | `config/config.php` | `HttpOnly`, `Secure`, `SameSite` 설정, 로그인 시 `session_regenerate_id()` |
| 관리자 권한 검증 | `admin/*.php` 상단 | `admin_only.php`로 서버 측 재검증 (화면 숨김만으로는 불충분) |
| 로그인 시도 제한 | `rate_limit.php` | 일정 횟수 실패 시 일정 시간 차단 |
| 입력값 검증 | `functions.php` | 서버에서 길이, 형식 검증 (클라이언트 검증은 보조) |
| 파일 업로드 보안 | `uploads/` | 확장자·용량 제한, 파일명 재생성, 실행 권한 제거 |
| 보안 로그 | `logs/`, `security_logs` | 로그인 실패, 권한 변경, 삭제 이력 기록 |
| 비밀값 관리 | `config/.env` | DB 비밀번호 등을 코드에 쓰지 않고 Git에서 제외 |
| 오류 노출 방지 | `config/config.php` | 운영 환경에서 `display_errors` 끄기, 로그로 기록 |
| 접근 제한 | `public/.htaccess` | 디렉토리 목록 비활성화, 보안 헤더 설정 |

### 21.1 사용자 메시지 원칙

-   로그인 실패 시 "아이디 또는 비밀번호가 올바르지 않습니다"처럼 **어느 쪽이 틀렸는지 알려주지 않습니다.**
-   삭제, 권한 변경 같은 위험 동작은 확인 절차를 거칩니다.
-   오류 메시지에 DB 구조나 서버 경로를 노출하지 않습니다.

## 22. 단계별 구현 순서

| 단계 | 작업 | 관련 파일 |
|---|---|---|
| 1 | XAMPP 설치, DB 생성 | `database/schema.sql` |
| 2 | 디자인 시스템 | `variables.css`, `base.css`, `components.css` |
| 3 | 공통 레이아웃 | `header.php`, `footer.php`, `toast.php` |
| 4 | DB 연결, 회원가입, 로그인 | `db.php`, `register.php`, `login.php` |
| 5 | 홈페이지 | `index.php` |
| 6 | 게시판 (목록, 작성, 수정, 삭제) | `board/*.php` |
| 7 | 방명록 | `guestbook.php` |
| 8 | 관리자 페이지 | `admin/*.php`, `admin_only.php` |
| 9 | 보안 보강 | `csrf.php`, `rate_limit.php`, `.htaccess`, 로그 |
| 10 | 반응형, 최종 점검 | 전체 |

## 23. 설치 및 실행 방법 (XAMPP)

1.  XAMPP에서 **Apache**와 **MySQL**을 시작합니다. (PHP 8.1 이상 필요)
2.  `mini-home` 폴더를 `C:\xampp\htdocs\` 안에 복사합니다.
3.  `http://localhost/phpmyadmin` → [SQL] 탭에서 `database/schema.sql`, 이어서 `database/seed.sql` 내용을 실행합니다.
4.  `config/.env.example`을 복사해 `config/.env`로 저장하고, 앱 DB 계정 비밀번호를 `schema.sql`의 값과 맞춥니다. (기본값은 반드시 변경)
5.  브라우저에서 `http://localhost/mini-home/public/`에 접속합니다.
6.  `seed.sql`의 관리자 `admin` / `Admin1234!`는 임시 값입니다. 터미널에서 `php bin/create_admin.php`로 **비밀번호를 즉시 재설정**합니다. (XAMPP: `C:\xampp\php\php.exe bin\create_admin.php`, Ubuntu: `sudo -u www-data php /var/www/mini-home/bin/create_admin.php`)

> `public/` 밖의 폴더(`includes`, `config`, `database`, `logs`, `uploads`)는 각 폴더의 `.htaccess`가 직접 접근을 막습니다.
> 운영 환경에서는 Apache `DocumentRoot`를 `mini-home/public`으로 지정하는 것이 가장 안전합니다. 그 경우 `APP_URL`은 비워 둡니다.
> 운영 환경에서는 HTTPS를 적용하고 `APP_DEBUG=0`을 유지하세요.

## 24. Docker 배포 (Ubuntu)

### 24.1 구성

| 컨테이너 | 이미지 | 역할 |
|---|---|---|
| `web` | `php:8.3-apache` (Dockerfile로 빌드) | PHP + Apache, `public/`을 웹 루트로 사용 |
| `db` | `mysql:8.0` | MySQL. 외부 포트를 열지 않고 `web`에서만 접근 |

-   DB 데이터는 `db_data`, 로그는 `app_logs`, 업로드는 `app_uploads` 볼륨에 저장되어 컨테이너를 지워도 유지됩니다.
-   설정값은 `config/.env` 파일 대신 컨테이너 환경변수로 전달합니다. (`config.php`는 파일 → 환경변수 → 기본값 순서로 읽습니다.)
-   DB 앱 계정은 SELECT/INSERT/UPDATE/DELETE 권한만 가집니다. (`docker/initdb/02-grants.sh`)
-   Docker로 처음 기동하면 **기본 관리자 계정이 없습니다.** `bin/create_admin.php`로 직접 만듭니다.

### 24.2 Docker 설치

``` bash
sudo apt update
sudo apt install -y ca-certificates curl
sudo install -m 0755 -d /etc/apt/keyrings
sudo curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
sudo chmod a+r /etc/apt/keyrings/docker.asc
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.asc] https://download.docker.com/linux/ubuntu $(. /etc/os-release && echo "${UBUNTU_CODENAME:-$VERSION_CODENAME}") stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null
sudo apt update
sudo apt install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
sudo usermod -aG docker $USER      # 적용하려면 로그아웃 후 다시 로그인
```

### 24.3 배포 순서

``` bash
unzip mini-home.zip && cd mini-home
cp docker.env.example .env
nano .env                           # DB_ROOT_PASSWORD, DB_PASSWORD 변경
docker compose up -d --build
docker compose ps                   # db: healthy, web: running 확인
docker compose exec web php bin/create_admin.php
```

브라우저에서 `http://서버IP:8080` 으로 접속합니다. (포트는 `.env`의 `WEB_PORT`)

### 24.4 운영 명령

| 작업 | 명령 |
|---|---|
| 로그 보기 | `docker compose logs -f web` / `docker compose logs -f db` |
| 앱 오류·보안 로그 | `docker compose exec web tail -f logs/error.log logs/security.log` |
| 중지 / 시작 | `docker compose stop` / `docker compose start` |
| 코드 수정 후 반영 | `docker compose up -d --build` |
| DB 백업 | `docker compose exec db sh -c 'mysqldump -uroot -p"$MYSQL_ROOT_PASSWORD" mini_home' > backup.sql` |
| DB 복원 | `docker compose exec -T db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" mini_home' < backup.sql` |
| 컨테이너 삭제 (데이터 유지) | `docker compose down` |
| 데이터까지 완전 삭제 | `docker compose down -v` (복구 불가) |

### 24.5 주의 사항

-   DB 비밀번호를 바꾸려면 `.env`만 수정해서는 안 됩니다. DB는 **최초 기동 때만** 초기화되므로, 이미 만들어졌다면 `ALTER USER`로 변경하거나 `down -v` 후 다시 시작해야 합니다.
-   인터넷에 공개할 때는 HTTPS를 적용하세요. (예: 앞단에 Caddy 또는 Nginx 리버스 프록시) 프록시 뒤에서는 로그인 시도 제한이 프록시 IP 기준으로 동작하고 세션 쿠키에 `Secure`가 자동 적용되지 않으므로, 이 부분은 추가 설정이 필요합니다.
-   방화벽은 필요한 포트만 엽니다. (`sudo ufw allow 8080/tcp`)

## 구현 시 최종 원칙

모든 페이지를 각각 따로 디자인하지 않습니다.

하나의 공통 디자인 시스템을 만들고 홈페이지, 로그인, 회원가입, 게시판,
관리자, 방명록이 모두 그 시스템을 공유하도록 구현합니다.

이렇게 하면 나중에 색상이나 버튼 모양을 수정하더라도 전체 사이트의
디자인을 일관되게 유지할 수 있습니다.
