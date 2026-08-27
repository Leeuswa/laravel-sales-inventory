# Laravel Sales Inventory — 판매·재고 관리 시스템

Laravel 기반의 매출·재고 관리 웹 애플리케이션입니다.
상품·분류 관리, 입고/출고 장부, 기간별 매출 집계, 크로스탭 통계, 차트 시각화, 엑셀 출력까지 판매 관리 업무의 흐름 전체를 구현했습니다.

- **형태**: 개인 프로젝트
- **기간**: 2025.09 – 2025.11
- **수상**: Laravel 웹 솔루션 경진대회 최우수상

---

## 화면 미리보기

### 대시보드 · 제품/재고 관리
| 메인 대시보드 | 제품 · 재고 목록 |
|:---:|:---:|
| ![대시보드](docs/screenshots/01-dashboard.png) | ![제품 목록](docs/screenshots/02-product.png) |

### 입출고 장부
| 매입장 | 매출장 |
|:---:|:---:|
| ![매입장](docs/screenshots/04-jangbui.png) | ![매출장](docs/screenshots/05-jangbuo.png) |

### 통계 · 분석
| 기간별 매출 | 월별·제품별 크로스탭 |
|:---:|:---:|
| ![기간별 매출](docs/screenshots/06-gigan.png) | ![크로스탭](docs/screenshots/08-crosstab.png) |

| 종류별 분포 차트 | BEST 제품 |
|:---:|:---:|
| ![차트](docs/screenshots/09-chart.png) | ![베스트](docs/screenshots/07-best.png) |

> 위 화면은 `DemoSeeder`로 생성한 예시 데이터 기준입니다. 재현 방법은 아래 [실행 방법](#실행-방법)을 참고하세요.

---

## 기술 스택

| 구분 | 기술 |
|------|------|
| Language | PHP 8.2+ |
| Framework | Laravel 12 (MVC) |
| View | Blade Template |
| Database | MySQL/MariaDB (또는 SQLite) |
| Library | Intervention Image (이미지 처리), PhpSpreadsheet (엑셀 출력) |
| 기타 | AJAX 비동기 처리, Chart 시각화 |

---

## 주요 기능

### 기준 정보 관리
- 회원 관리, 로그인/로그아웃 (`LoginController`, `MemberController`)
- 상품 등록·수정·삭제·조회, 이미지 업로드 (`ProductController`, `PictureController`)
- 상품 분류(구분) 관리 (`GubunController`)

### 입출고 장부
- 입고 장부 / 출고 장부 분리 관리 (`JangbuiController` / `JangbuoController`)
- 장부 기록 기반 실시간 재고 조회
- 상품 검색 (`FindproductController`)

### 통계 / 분석
- **기간별 매출 조회** — `whereBetween`으로 기간 필터링 후 집계, 엑셀(xlsx) 다운로드 지원 (`GiganController` + PhpSpreadsheet)
- **크로스탭 통계** — 상품별 `groupBy` 집계로 교차 분석표 생성 (`CrosstabController`)
- **베스트 상품** — 판매량 상위 상품 집계 (`BestController`)
- **차트 시각화** — 매출/판매 데이터를 차트로 렌더링 (`ChartController`)

---

## 프로젝트 구조

```text
app/
├── Http/Controllers/    기능별 컨트롤러 (상품·분류·장부·통계·차트 등 14개)
└── Models/              Eloquent 모델 (Product, Gubun, Jangbu, Member)
routes/web.php           라우트 정의
resources/views/         Blade 뷰 (기능별 디렉터리 구성)
database/migrations/     테이블 마이그레이션
```

---

## 구현 포인트

- **Eloquent 관계와 조인 집계**: 장부(Jangbu)–상품(Product)–분류(Gubun)를 연결해 기간별 매출과 크로스탭 통계를 쿼리 빌더의 `whereBetween`, `groupBy`, 집계 함수로 처리했습니다.
- **AJAX 기반 화면 갱신**: 통계·차트 화면에서 조건 변경 시 페이지 전체 리로드 없이 데이터 영역만 비동기로 갱신하도록 구현했습니다 (`AjaxController`).
- **엑셀 리포트 출력**: PhpSpreadsheet로 기간별 매출 조회 결과를 xlsx 파일로 생성해 다운로드하도록 구현, 실무에서 요구되는 리포트 출력 흐름을 경험했습니다.
- **이미지 처리**: Intervention Image로 상품 이미지 업로드 시 리사이징 처리.

---

## 실행 방법

```bash
composer install
cp .env.example .env       # DB 접속 정보 설정
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan db:seed --class=DemoSeeder   # (선택) 예시 제품·구분·입출고 장부 데이터 생성
php artisan serve          # http://localhost:8000
```

`DemoSeeder`는 위 [화면 미리보기](#화면-미리보기)와 동일한 예시 데이터(구분·제품·입출고 장부)를 만들어 줍니다.
로그인 계정은 관리자 `admin` / `admin123`, 직원 `staff` / `staff123` 입니다.

> 월별·연도별 통계(크로스탭·차트)는 `month()`·`year()` 등 MySQL/MariaDB 함수를 사용하므로,
> 통계 기능까지 확인하려면 SQLite가 아닌 MySQL/MariaDB로 실행하는 것을 권장합니다.

### 저장소 제외 항목
`.env`, `vendor/`, `node_modules/`, 로그·세션·캐시, 로컬 SQLite DB 파일

---

## 배운 점

Laravel MVC 구조에서 Controller–Model–View–Route의 역할 분담을 익혔고, 특히 단순 CRUD를 넘어 **집계 쿼리, 교차 통계, 파일 출력** 같은 실무형 기능을 프레임워크 위에서 구현하는 경험을 했습니다. 이 경험은 이후 Spring Boot 프로젝트에서 QueryDSL로 동적 집계 쿼리를 다룰 때 기반이 되었습니다.
