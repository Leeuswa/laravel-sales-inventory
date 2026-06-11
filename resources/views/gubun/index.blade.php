    @extends('main')
    @section('content')
	<br>
	<div class="alert mycolor1" role="alert">구분</div>

	<script>
		function find_text()
		{
			form1.action="{{route('gubun.index')}}";
			form1.submit();
		}
	</script>

	<form name="form1" action="">
	<div class="row">
		<div class="col-3" align="left">
			<div class="input-group input-group-sm">
				<span class="input-group-text">이름</span>
				<input type="text" name="text1" value="{{$text1}}" class="form-control" 
					onKeydown="if (event.keyCode == 13) { find_text(); }"> 
				<button class="btn mycolor1" type="button" onClick="find_text();">검색</button>
			</div>
		</div>
		<div class="col-9" align="right">
			<a href="{{route('gubun.create')}}{{$tmp}}" class="btn btn-sm mycolor1">추가</a>
		</div>
	</div>
	</form>

	<table class="table table-sm table-bordered table-hover mymargin5">
		<thead>
			<tr>
				<td class="mycolor2" width="10%">번호</td>
				<td class="mycolor2" width="20%">이름</td>
				
			</tr>
		</thead>
		@foreach($list as $row)
       

       <tr>
        <td>{{ $row->id }}</td>
        <td><a href="{{route('gubun.show',$row->id)}}{{$tmp}}">{{ $row->name }}</a></td>
        
</tr>
@endforeach
            

	</table>

	<div class="row">
<div class="col">
{{ $list->links( 'mypagination') }}
	</div>
</div>
   @endsection