@extends('main')
@section('content')

<br>
<div class="alert mycolor1" role="alert">회사목록</div>

<script>
	function find_text() {
		form1.action = "{{ route('test.index') }}";
		form1.submit();
	}
</script>

<form name="form1" method="get" action="">
	<div class="row">
		<div class="col-3" align="left">
			<div class="input-group input-group-sm">
				<span class="input-group-text">회사명</span>
				<input type="text" name="text1" value="{{ $text1 }}" class="form-control"
					onkeydown="if (event.keyCode == 13) { find_text(); }">
				<button class="btn mycolor1" type="button" onclick="find_text();">검색</button>
			</div>
		</div>
		<div class="col-9" align="right">
			<a href="{{ route('test.create') }}{{ $tmp }}" class="btn btn-sm mycolor1">추가</a>
		</div>
	</div>
</form>

<table class="table table-sm table-bordered table-hover mymargin5">
	<thead>
		<tr class="mycolor2">
			<td width="10%">번호</td>
			<td width="25%">회사명</td>
			<td width="20%">전화번호</td>
			<td width="25%">창립일</td>
			<td width="20%">회사분류</td>
		</tr>
	</thead>

	@php
		$a_cokind = array("선택", "대기업", "중소기업", "벤처", "개인");
	@endphp

	@foreach($list as $row)
@php
    $cotel1 = trim(substr($row->cotel, 0, 3));
    $cotel2 = trim(substr($row->cotel, 3, 4));
    $cotel3 = trim(substr($row->cotel, 7, 4));
    $cotel = $cotel1 . "-" . $cotel2 . "-" . $cotel3;
@endphp

<tr>
    <td>{{ $row->id }}</td>
    <td><a href="{{ route('test.show', $row->id) }}{{ $tmp }}">{{ $row->coname }}</a></td>
    <td>{{ $cotel }}</td>
    <td>{{ $row->startday }}</td>
    <td>{{ $a_cokind[$row->cokind] ?? '' }}</td>
</tr>
@endforeach

</table>

<div class="row">
	<div class="col">
		{{ $list->links('mypagination') }}
	</div>
</div>

@endsection
