Mini Home

PHP + MySQL로 만든 작은 커뮤니티 홈페이지입니다. 회원가입·로그인, 게시판, 방명록, 관리자 페이지를 제공하며 Docker와 Kubernetes 환경에서 실행할 수 있습니다.

주요 기능

회원가입 / 로그인 / 로그아웃

게시판 (검색, 페이지네이션, 글 작성·수정·삭제)

방명록

관리자 페이지 (대시보드, 회원 권한 변경·삭제, 게시글 관리, 보안 기록)

보안 기능

비밀번호 해싱(password_hash), PDO prepared statement, 출력 이스케이프(XSS), CSRF 토큰, 세션 쿠키 보안 설정, 로그인 시도 제한, 서버 측 관리자 권한 검증, 보안 로그, 엄격한 CSP 헤더

빠른 시작 (Docker Compose)

필요한 것: Docker, Docker Compose, Git

git clone https://github.com/<내-계정>/mini-home.git
cd mini-home

cp docker.env.example .env
# .env 파일을 열어 DB_ROOT_PASSWORD, DB_PASSWORD 변경

docker compose up -d --build

docker compose exec web php bin/create_admin.php

브라우저 접속:

http://localhost:8080

처음 기동 시 기본 관리자 계정은 없습니다. 위 명령으로 직접 생성합니다.

Kubernetes 배포

Ubuntu 환경의 단일 노드 Kubernetes 클러스터에 Mini Home을 배포합니다.

1. Kubernetes 구성

항목

설정

Namespace

mini-home

Web

PHP 8.3 + Apache

Database

MySQL 8.0

Web Service

NodePort

Web Port

30083

DB Service

ClusterIP 3306

Storage

PV / PVC

Storage 용량

5Gi

ConfigMap

mini-home-config

Secret

mini-home-secret

2. Kubernetes 파일 구조

k8s/
├── mysql-storage.yaml
├── mysql-config.yaml
├── mysql-deployment.yaml
└── web-deployment.yaml

파일

역할

mysql-storage.yaml

PersistentVolume 및 PersistentVolumeClaim

mysql-config.yaml

ConfigMap 설정

mysql-deployment.yaml

MySQL Deployment 및 Service

web-deployment.yaml

웹 Deployment 및 NodePort Service

3. Namespace 생성

kubectl create namespace mini-home

4. PV/PVC 생성

sudo mkdir -p /data/k8s/mini-home/mysql

kubectl apply -f k8s/mysql-storage.yaml

PV와 PVC 상태 확인:

kubectl get pv,pvc -n mini-home

정상 상태는 Bound입니다.

5. ConfigMap 생성

kubectl apply -f k8s/mysql-config.yaml

6. Secret 생성

기존 .env 파일의 비밀번호를 Kubernetes Secret으로 등록합니다.

kubectl create secret generic mini-home-secret \
  -n mini-home \
  --from-literal=MYSQL_ROOT_PASSWORD="$(grep '^DB_ROOT_PASSWORD=' .env | cut -d '=' -f2-)" \
  --from-literal=MYSQL_PASSWORD="$(grep '^DB_PASSWORD=' .env | cut -d '=' -f2-)"

Secret 확인:

kubectl get secret -n mini-home

주의: .env 파일과 실제 비밀번호는 GitHub에 업로드하지 않습니다.

7. MySQL 배포

kubectl apply -f k8s/mysql-deployment.yaml

MySQL 실행 상태 확인:

kubectl get pods -n mini-home

MySQL 로그 확인:

kubectl logs deployment/mini-home-db -n mini-home

8. 데이터베이스 테이블 생성

기존 프로젝트의 SQL 초기화 파일을 Kubernetes MySQL에 적용합니다.

kubectl exec -i deployment/mini-home-db -n mini-home -- \
  sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD"' \
  < docker/initdb/01-schema.sql

테이블 확인:

kubectl exec -it deployment/mini-home-db -n mini-home -- \
  sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" -D mini_home -e "SHOW TABLES;"'

9. 웹 애플리케이션 배포

kubectl apply -f k8s/web-deployment.yaml

배포 상태 확인:

kubectl get all -n mini-home

10. 웹 접속

브라우저에서 다음 주소로 접속합니다.

http://10.0.2.15:30083

NodePort를 통해 Kubernetes 외부에서 웹 애플리케이션에 접근할 수 있습니다.

11. MySQL 데이터 영속성

Kubernetes에서는 PersistentVolume(PV)과 PersistentVolumeClaim(PVC)을 이용해 데이터베이스 파일을 저장합니다.

항목

설정

PV 이름

mini-home-mysql-pv

PVC 이름

mysql-pvc

저장 경로

/data/k8s/mini-home/mysql

용량

5Gi

Access Mode

ReadWriteOnce

Reclaim Policy

Retain

MySQL Deployment는 Recreate 업데이트 전략을 사용합니다.

하나의 PVC를 사용하는 MySQL Pod가 동시에 실행되지 않도록 기존 Pod를 종료한 후 새 Pod를 생성합니다.

12. 주요 관리 명령어

전체 리소스 확인:

kubectl get all -n mini-home

Pod 확인:

kubectl get pods -n mini-home

서비스 확인:

kubectl get services -n mini-home

저장 공간 확인:

kubectl get pv,pvc -n mini-home

웹 로그 확인:

kubectl logs deployment/mini-home-web -n mini-home

MySQL 로그 확인:

kubectl logs deployment/mini-home-db -n mini-home

웹 Deployment 재시작:

kubectl rollout restart deployment/mini-home-web -n mini-home

MySQL Deployment 재시작:

kubectl rollout restart deployment/mini-home-db -n mini-home

MySQL 재시작 후 상태 확인:

kubectl rollout status deployment/mini-home-db -n mini-home

13. Docker Compose와 Kubernetes 접속 주소

구분

Docker Compose

Kubernetes

웹 접속

http://10.0.2.15:8083

http://10.0.2.15:30083

웹 실행 단위

Container

Pod

DB 실행 단위

Container

Pod

네트워크

Docker Network

Kubernetes Service

저장 공간

Docker Volume

PV/PVC

환경 설정

.env

ConfigMap

비밀번호 관리

.env

Secret

배포 관리

Docker Compose

Deployment

두 환경은 별도의 MySQL 데이터베이스를 사용합니다. 데이터는 자동으로 공유되거나 동기화되지 않습니다.

테스트 결과

Kubernetes 환경에서 다음 항목을 확인했습니다.

회원가입 및 로그아웃

게시글 작성·수정·삭제

방명록 등록·삭제

MySQL Pod 재시작

PVC 데이터 영속성 확인

PV/PVC Bound 상태 확인

ConfigMap 및 Secret 확인

NodePort 외부 접속 HTTP 200 OK 확인

문서

배포·이식·GitHub 업로드 가이드

디자인 가이드 및 상세 설계

디렉토리 구조

public/      웹 루트 (페이지, CSS, JS)
includes/    공통 PHP (DB, 인증, CSRF, 헤더/푸터)
config/      설정 (.env는 Git에 포함되지 않음)
database/    schema.sql, seed.sql
bin/         터미널 전용 도구 (create_admin.php)
docker/      Docker 설정 및 DB 초기화
docs/        문서
k8s/         Kubernetes YAML 파일

라이선스

(사용할 라이선스를 정해 LICENSE 파일을 추가하세요.)
