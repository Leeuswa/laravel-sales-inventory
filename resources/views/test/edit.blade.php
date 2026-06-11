@extends('main')
@section('content')

@php
    $cotel1 = trim(substr($row->cotel, 0, 3));
    $cotel2 = trim(substr($row->cotel, 3, 4));
    $cotel3 = trim(substr($row->cotel, 7, 4));
@endphp

<br>
<div class="alert mycolor1" role="alert">회사 수정</div>

<form name="form1" method="post" action="{{ route('test.update', $row->id) }}{{ $tmp }}">
    @csrf
    @method('PATCH')

    <table class="table table-sm table-bordered mymargin5">
        <tr>
            <td width="20%" class="mycolor2">번호</td>
            <td width="80%" align="left">{{ $row->id }}</td>
        </tr>

        <tr>
            <td width="20%" class="mycolor2"><font color="red">*</font> 회사명</td>
            <td width="80%" align="left">
                <div class="d-inline-flex">
                    <input type="text" name="coname" size="20" maxlength="20" 
                           value="{{ $row->coname }}" class="form-control form-control-sm">
                </div>
                @error("coname") {{ $message }} @enderror
            </td>
        </tr>

        <tr>
            <td width="20%" class="mycolor2">전화번호</td>
            <td width="80%" align="left">
                <div class="d-inline-flex">
                    <input type="text" name="cotel1" size="3" maxlength="3"
                           value="{{ $cotel1 }}" class="form-control form-control-sm"> -
                    <input type="text" name="cotel2" size="4" maxlength="4"
                           value="{{ $cotel2 }}" class="form-control form-control-sm"> -
                    <input type="text" name="cotel3" size="4" maxlength="4"
                           value="{{ $cotel3 }}" class="form-control form-control-sm">
                </div>
            </td>
        </tr>

        <tr>
            <td width="20%" class="mycolor2">창립일</td>
            <td width="80%" align="left">
                <div class="d-inline-flex">
                    <input type="date" name="startday" 
                           value="{{ $row->startday }}" class="form-control form-control-sm">
                </div>
            </td>
        </tr>

        <tr>
            <td width="20%" class="mycolor2"><font color="red">*</font> 회사분류</td>
            <td width="80%" align="left">
                <div class="d-inline-flex">
                    @php
                        $a_cokind = array("선택", "대기업", "중소기업", "벤처", "개인");
                        $n_cokind = count($a_cokind);
                    @endphp
                    <select name="cokind" class="form-select form-select-sm">
                        @for ($i = 0; $i < $n_cokind; $i++)
                            <option value="{{ $i }}" {{ $row->cokind == $i ? 'selected' : '' }}>
                                {{ $a_cokind[$i] }}
                            </option>
                        @endfor
                    </select>
                </div>
                @error("cokind") {{ $message }} @enderror
            </td>
        </tr>
    </table>

    <div align="center">
        <input type="submit" value="저장" class="btn btn-sm mycolor1">&nbsp;
        <input type="button" value="이전화면" class="btn btn-sm mycolor1" onclick="history.back();">
    </div>

</form>
@endsection
