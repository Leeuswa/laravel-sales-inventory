@extends('main')
@section('content')

<meta name="_token" content="{{ csrf_token() }}">
<br>

<div class="my-title">Ajax 구분</div>

<script>
    function find_text() {
        form1.action = "{{ route('ajax.index') }}";
        form1.submit();
    }

    // -------------------------
    // 1) 추가 버튼 클릭
    // -------------------------
    $(document).on("click", ".ajax_add", function () {
        $("#kind").val("add");
        $(".modal-title").text("구분 추가");
        $("#data_id").val("");
        $("#data_name").val("");
    });

    // -------------------------
    // 2) 수정 버튼 클릭
    // -------------------------
    $(document).on("click", ".ajax_edit", function () {
        $("#kind").val("edit");
        $(".modal-title").text("구분 수정");
        $("#data_id").val($(this).data("id"));
        $("#data_name").val($(this).data("name"));
    });

    $(function () {

        // -------------------------
        // 3) 저장 클릭 (공용)
        // -------------------------
        $("#ajax_save").click(function () {

            const id = $("#data_id").val();
            const name = $("#data_name").val();

            // Bootstrap5 모달 핸들러 (중요)
            const modal = bootstrap.Modal.getInstance(document.getElementById('ajaxModal'));

            // ================================
            // ADD (추가)
            // ================================
            if ($("#kind").val() === "add") {

                $.ajax({
                    headers: { "X-CSRF-TOKEN": $("meta[name='_token']").attr("content") },
                    url: "ajax",
                    type: "POST",
                    data: { name: name },
                    dataType: "json",
                    success: function (data) {

                        modal.hide();   // ★ Bootstrap5 모달 닫기

                        let id = data.id;

                        $("#table_list").append(
                            "<tr id='rowno" + id + "'>" +
                            "<td>" + id + "</td>" +
                            "<td><a href='#ajaxModal' data-bs-toggle='modal' data-bs-target='#ajaxModal' " +
                            "class='ajax_edit' data-id='" + id + "' data-name='" + name + "'>" + name + "</a></td>" +
                            "<td><a href='#' rowno='" + id + "' class='ajax_del btn btn-sm btn-del'>삭제</a></td>" +
                            "</tr>"
                        );
                    }
                });
            }

            // ================================
            // EDIT (수정)
            // ================================
            else {

                $.ajax({
                    headers: { "X-CSRF-TOKEN": $("meta[name='_token']").attr("content") },
                    url: "ajax/" + id,
                    type: "POST",
                    data: { _method: "PATCH", name: name },
                    success: function () {

                        modal.hide();   // ★ Bootstrap5 모달 닫기

                        $("#rowno" + id).replaceWith(
                            "<tr id='rowno" + id + "'>" +
                            "<td>" + id + "</td>" +
                            "<td><a href='#ajaxModal' data-bs-toggle='modal' data-bs-target='#ajaxModal' " +
                            "class='ajax_edit' data-id='" + id + "' data-name='" + name + "'>" + name + "</a></td>" +
                            "<td><a href='#' rowno='" + id + "' class='ajax_del btn btn-sm btn-del'>삭제</a></td>" +
                            "</tr>"
                        );
                    }
                });
            }

        });


        // -------------------------
        // 4) 삭제 버튼
        // -------------------------
        $("#table_list").on("click", ".ajax_del", function () {

            if (!confirm("삭제할까요?")) return;

            let id = $(this).attr("rowno");

            $.ajax({
                headers: { "X-CSRF-TOKEN": $('meta[name="_token"]').attr('content') },
                url: "ajax/" + id,
                type: "POST",
                data: { _method: 'DELETE' },
                success: function () {
                    $("#rowno" + id).remove();
                }
            });

        });

    });
</script>


<!-- 검색 영역 -->
<form name="form1" action="">
    <div class="row">
        <div class="col-3">
            <div class="input-group input-group-sm">
                <span class="input-group-text">이름</span>
                <input type="text" name="text1" value="{{ $text1 }}" class="form-control"
                       onkeydown="if (event.keyCode==13) find_text();">
                <button class="btn btn-search" type="button" onclick="find_text();">검색</button>
            </div>
        </div>

        <div class="col-9 text-end">
            <a href="#" class="ajax_add btn btn-add"
               data-bs-toggle="modal" data-bs-target="#ajaxModal">
                추가
            </a>
        </div>
    </div>
</form>


<!-- 목록 -->
<table class="table table-sm table-bordered table-hover mymargin5" id="table_list">
    <tr class="ajax-table-header">
        <td width="10%">번호</td>
        <td width="80%">이름</td>
        <td width="10%">삭제</td>
    </tr>

    @foreach ($list as $row)
    <tr id="rowno{{ $row->id }}">
        <td>{{ $row->id }}</td>
        <td>
            <a href="#ajaxModal" data-bs-toggle="modal" data-bs-target="#ajaxModal"
               class="ajax_edit"
               data-id="{{ $row->id }}"
               data-name="{{ $row->name }}">
               {{ $row->name }}
            </a>
        </td>
        <td>
            <a href="#" rowno="{{ $row->id }}" class="ajax_del btn btn-sm btn-del">삭제</a>
        </td>
    </tr>
    @endforeach
</table>

<div class="row">
    <div class="col">
        {{ $list->links('mypagination') }}
    </div>
</div>


<!-- Modal -->
<div class="modal fade" id="ajaxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">

            <div class="modal-header mycolor1">
                <h5 class="modal-title">구분 추가</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body bg-light">
                <form name="form2">
                    <input type="hidden" id="kind">

                    <table class="table table-sm table-borderless mymargin5">
                        <tr>
                            <td width="30%">번호</td>
                            <td>
                                <input type="text" id="data_id" class="form-control form-control-sm" disabled>
                            </td>
                        </tr>
                        <tr>
                            <td>구분명</td>
                            <td>
                                <input type="text" id="data_name" class="form-control form-control-sm">
                            </td>
                        </tr>
                    </table>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-add btn-sm" id="ajax_save">저장</button>
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">닫기</button>
            </div>

        </div>
    </div>
</div>

@endsection
