# Laravel Sales Inventory

Laravel 기반 매출·재고 관리 프로젝트입니다. 상품, 분류, 입출고 장부, 통계와 차트 기능을 포함합니다.

## 주요 기능
- 회원 관리 및 로그인/로그아웃
- 상품 등록, 수정, 삭제, 조회
- 상품 분류 관리
- 입고/출고 장부 관리
- 재고 조회 및 상품 검색
- 기간별 매출 조회 및 엑셀 출력
- 베스트 상품, 크로스탭, 차트 기능
- 이미지 업로드 및 AJAX 처리

## 사용 기술
- PHP 8.2+
- Laravel 12
- Blade Template
- MySQL/MariaDB 또는 SQLite
- Composer
- Intervention Image
- PhpSpreadsheet

## 실행 방법

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan serve
```

## GitHub 업로드 시 제외한 항목
- `.env`
- `vendor/`
- `node_modules/`
- 로그, 세션, 캐시 파일
- 로컬 SQLite DB 파일

## 포트폴리오 설명
이 프로젝트는 Laravel MVC 구조를 기반으로 Controller, Model, View, Route를 구성하고 데이터베이스와 연동하여 웹 서비스의 기본 CRUD 흐름을 구현한 실습 프로젝트입니다.
