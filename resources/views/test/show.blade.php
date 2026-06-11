    @extends('main')
    @section('content')

   <?php
$cotel1 = trim(substr($row->cotel, 0, 3));
$cotel2 = trim(substr($row->cotel, 3, 4));
$cotel3 = trim(substr($row->cotel, 7, 4));
$cotel = $cotel1 . "-" . $cotel2 . "-" . $cotel3;
?>
    @php
        $a_cokind = array("선택", "대기업", "중소기업", "벤처", "개인");
        $cokind_name = $a_cokind[$row->cokind] ?? '';
    @endphp

    <br>
    <div class="alert mycolor1" role="alert">회사 정보</div>

    <form name="form1" method="post" action="">
        @csrf
        <table class="table table-sm table-bordered mymargin5">
            <tr>
                <td width="20%" class="mycolor2">번호</td>
                <td width="80%" align="left">{{ $row->id }}</td>
            </tr>
            <tr>
                <td width="20%" class="mycolor2"><font color="red">*</font> 회사명</td>
                <td width="80%" align="left">{{ $row->coname }}</td>
            </tr>
            <tr>
                <td width="20%" class="mycolor2">전화번호</td>
                <td width="80%" align="left">{{ $cotel }}</td>
            </tr>
            <tr>
                <td width="20%" class="mycolor2">창립일</td>
                <td width="80%" align="left">{{ $row->startday }}</td>
            </tr>
            <tr>
                <td width="20%" class="mycolor2">회사분류</td>
                <td width="80%" align="left">{{ $cokind_name }}</td>
            </tr>
        </table>

        <div align="center">
            <a href="{{ route('test.edit', $row->id) }}{{ $tmp }}" class="btn btn-sm mycolor1">수정</a>

            <form action="{{ route('test.destroy', $row->id) }}" method="POST" style="display:inline-block">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm mycolor1" onclick="return confirm('삭제할까요?');">삭제</button>
            </form>

            <input type="button" value="이전화면" class="btn btn-sm mycolor1" onclick="history.back();">
        </div>
    </form>

    @endsection
