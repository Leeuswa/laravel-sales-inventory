<!doctype html>
<html lang="kr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>판매관리</title>

    <link href="{{ asset('my/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('my/css/my.css') }}" rel="stylesheet">

    <script src="{{ asset('my/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('my/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('my/js/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('my/js/bootstrap5-datetimepicker.js') }}"></script>

    <link href="{{ asset('my/css/bootstrap5-datetimepicker.css') }}" rel="stylesheet">
    <link href="{{ asset('my/css/all.min.css') }}" rel="stylesheet">
</head>

<body style="background:#FFF9EC;">

<!-- ==================================================
     HEADER (Sticky Lemon 스타일 Navbar)
================================================== -->
<nav class="navbar navbar-expand-lg" style="background:#FFFFFF; border-bottom:2px solid #F2DFBB; padding:15px 30px; box-shadow:0 4px 12px rgba(0,0,0,0.05);">
    <div class="container-fluid">

        <a class="navbar-brand" href="#" style="font-size:26px; font-weight:900; color:#FFB84C;">🍋 Movie Shop</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link" href="{{route('jangbui.index')}}">매입</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{route('jangbuo.index')}}">매출</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{route('gigan.index')}}">기간조회</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">통계</a>

                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{route('best.index')}}">BEST제품</a></li>
                        <li><a class="dropdown-item" href="{{route('crosstab.index')}}">월별제품별현황</a></li>
                        <li><a class="dropdown-item" href="{{route('chart.index')}}">종류별 분포도</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">기초정보</a>

                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{route('gubun.index')}}">구분</a></li>
                        <li><a class="dropdown-item" href="{{route('product.index')}}">제품</a></li>

                        @if(session()->get("rank")==1)
                            <li><hr></li>
                            <li><a class="dropdown-item" href="{{route('member.index')}}">사용자</a></li>
                        @endif
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{route('picture.index')}}">사진</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{route('ajax.index')}}">Ajax</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{route('test.index')}}">Test</a>
                </li>

            </ul>

            @if (!session()->exists("uid"))
                <button class="btn btn-warning" style="border-radius:12px; padding:6px 14px;" 
                        data-bs-toggle="modal" data-bs-target="#exampleModal">
                    로그인
                </button>
            @else
                <a href="{{ url('login/logout') }}" class="btn btn-secondary" style="border-radius:12px;">
                    로그아웃
                </a>
            @endif

        </div>
    </div>
</nav>

<!-- ==================================================
     CAROUSEL (라운드 + 파스텔 느낌)
================================================== -->
<div class="container mt-4">
    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel" style="border-radius:20px; overflow:hidden;">
        
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">

            <div class="carousel-item active">
                <img src="{{ asset('/my/img/main11.jpg') }}" class="d-block w-100 slide-img">
            </div>

            <div class="carousel-item">
                <img src="{{ asset('/my/img/main22.jpg') }}" class="d-block w-100 slide-img">
            </div>

            <div class="carousel-item">
                <img src="{{ asset('/my/img/main33.jpg') }}" class="d-block w-100 slide-img">
            </div>

        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>
</div>


<!-- ==================================================
     PAGE CONTENT
================================================== -->
<div class="container mt-4" style="padding:25px; background:#FFFFFF; border-radius:20px; box-shadow:0 5px 20px rgba(0,0,0,0.05);">
    @yield('content')
</div>


<!-- ==================================================
     LOGIN MODAL (파스텔톤)
================================================== -->
<div class="modal fade" id="exampleModal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content" style="border-radius:15px;">

            <div class="modal-header" style="background:#FFD48A; border-top-left-radius:15px; border-top-right-radius:15px;">
                <h5 class="modal-title">로그인</h5>
                <button class="btn-close"></button>
            </div>

            <div class="modal-body bg-light" style="background:#FFF7E3 !important;">
                <form name="form_login" method="post" action="{{ url('login/check') }}">
                    @csrf

                    <table class="table table-borderless mymargin5">
                        <tr>
                            <td width="30%"><strong>아이디</strong></td>
                            <td width="70%"><input type="text" name="uid" class="form-control"></td>
                        </tr>

                        <tr>
                            <td><strong>암호</strong></td>
                            <td><input type="password" name="pwd" class="form-control"></td>
                        </tr>
                    </table>

                </form>
            </div>

            <div class="modal-footer" style="background:#FFEBC8; border-bottom-left-radius:15px; border-bottom-right-radius:15px;">
                <button class="btn btn-warning btn-sm" onclick="form_login.submit();">확인</button>
                <button class="btn btn-light btn-sm" data-bs-dismiss="modal">닫기</button>
            </div>

        </div>
    </div>
</div>


</body>
</html>
