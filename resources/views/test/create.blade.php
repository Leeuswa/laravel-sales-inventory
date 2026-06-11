@extends('main')
@section('content')

<br>
<div class="alert mycolor1" role="alert">회사 등록</div>

<form name="form1" method="post" action="{{ route('test.store') }}{{ $tmp }}">
    @csrf

    <table class="table table-sm table-bordered mymargin5">
        <tr>
            <td width="20%" class="mycolor2">번호</td>
            <td width="80%" align="left"></td>
        </tr>
        <tr>
            <td width="20%" class="mycolor2"><font color="red">*</font> 회사명</td>
            <td width="80%" align="left">
                <div class="d-inline-flex">
                    <input type="text" name="coname" size="20" maxlength="20"
                        value="{{ old('coname') }}" class="form-control form-control-sm">
                </div>
                @error("coname") {{ $message }} @enderror
            </td>
        </tr>

        <tr>
            <td width="20%" class="mycolor2">전화번호</td>
            <td width="80%" align="left">
                <div class="d-inline-flex">
                    <input type="text" name="cotel1" size="3" maxlength="3" value="{{ old('cotel1') }}" class="form-control form-control-sm"> -
                    <input type="text" name="cotel2" size="4" maxlength="4" value="{{ old('cotel2') }}" class="form-control form-control-sm"> -
                    <input type="text" name="cotel3" size="4" maxlength="4" value="{{ old('cotel3') }}" class="form-control form-control-sm">
                </div>
            </td>
        </tr>

        <tr>
            <td width="20%" class="mycolor2">창립일</td>
            <td width="80%" align="left">
                <div class="d-inline-flex">
                    <input type="date" name="startday"
                        value="{{ old('startday') }}" class="form-control form-control-sm">
                </div>
            </td>
        </tr>
        <tr>
            <td width="20%" class="mycolor2"><font color="red">*</font> 회사분류</td>
            <td width="80%" align="left">
                <div class="d-inline-flex">
                    <select name="cokind" class="form-select form-select-sm">
                        @php
                            $a_cokind = array("선택", "대기업", "중소기업", "벤처", "개인");
                            $n_cokind = count($a_cokind);
                        @endphp
                        @for ($i = 0; $i < $n_cokind; $i++)
                            <option value="{{ $i }}" {{ old('cokind') == $i ? 'selected' : '' }}>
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
