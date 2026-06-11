
@extends('main')
@section('content')

<br>
	<div class="alert mycolor1" role="alert">구분</div>

<form name="form1" method="post" action="">
    @csrf
    <table class="table table-sm table-bordered mymargin5">
        <tr>
            <td width="20%" class="mycolor2">번호</td>
            <td width="80%" align="left">{{ $row->id }}</td>
        </tr>
        <tr>
            <td width="20%" class="mycolor2"><font color="red">*</font> 구분명</td>
            <td width="80%" align="left">{{ $row->name }}</td>
        </tr>
    </table>

	<div align="center">
    {{-- 수정 버튼 --}}
    <a href="{{ route('gubun.edit', $row->id) }}{{$tmp}}" class="btn btn-sm mycolor1">수정</a>

    {{-- 삭제 버튼 --}}
    <form action="{{ route('gubun.destroy', $row->id) }}" method="POST" style="display:inline-block">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm mycolor1"
                onclick="return confirm('삭제할까요 ?');">삭제</button>
    </form>

    {{-- 이전화면 버튼 --}}
    <input type="button" value="이전화면" class="btn btn-sm mycolor1" onclick="history.back();">
</div>

	</form>

     @endsection