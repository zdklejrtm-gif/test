<?php include $_SERVER["DOCUMENT_ROOT"].'/admin/inc/_head.php'; ?>
<?php
require_once $_SERVER["DOCUMENT_ROOT"].'/admin/inc/dbconn.php'; // MySQL DB 연결

chkLogin();

$l_page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$listSize = 10;
$pagingSize = 10;
$offset = ($l_page - 1) * $listSize;

$siteCd = mysqli_real_escape_string($conn, $SiteCode);

// 전체 건수
$sql_count = "SELECT COUNT(*) as cnt FROM TBL_NEWS WHERE SITECD = '$siteCd'";
$result_count = mysqli_query($conn, $sql_count);
$total = mysqli_fetch_assoc($result_count)['cnt'];
$l_last = ceil($total / $listSize);

// 리스트 쿼리
$sql_list = "
    SELECT NIDX, NMEDIA, NTITLE, NCONTENT, NURL, DATE_FORMAT(REGDATE, '%Y-%m-%d') AS rdate
    FROM TBL_NEWS
    WHERE SITECD = '$siteCd'
    ORDER BY REGDATE DESC
    LIMIT $offset, $listSize
";
$result_list = mysqli_query($conn, $sql_list);
?>

<body>
<main>
    <header>
        <?php include $_SERVER["DOCUMENT_ROOT"].'/admin/inc/_header.php'; ?>
    </header>
    <section class="main">
        <?php include $_SERVER["DOCUMENT_ROOT"].'/admin/inc/_left.php'; ?>
        <div class="maincontent">
            <div class="wrap">
                <div class="titlename">
                    <h2>언론홍보</h2>
                </div>
                <div class="content">
                    <ul id="table-wrap" class="tableWrap">
                        <li class="conheader rightOnly">
                            <div class="right">
                                <div class="iconWrap registWrap">
                                    <i>아이콘</i>
                                    <button type="button" class="icon iconbg regist btn-reg" id="btn-reg">등록하기</button>
                                </div>
                            </div>
                        </li>
                        <li class="table_boxWrap tabcontent">
                            <div class="table_box">
                                <div class="scroll">
                                    <table summary="리스트" class="list">
                                        <colgroup>
                                            <col width="50px;">
                                            <col width="50px;">
                                            <col width="200px;">
                                            <col width="300px;">
                                            <col width="460px;">
                                            <col width="90px;">
                                        </colgroup>
                                        <thead>
                                            <tr>
                                                <th class="border">선택</th>
                                                <th class="border">No</th>
                                                <th class="border">매체사</th>
                                                <th class="border">제목</th>
                                                <th class="border">내용</th>
                                                <th class="border">등록일</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($total > 0) {
                                                $cntidx = $total - $offset;
                                                while ($row = mysqli_fetch_assoc($result_list)) {
                                            ?>
                                                <tr class="con_list">
                                                    <td class="border"><input type="checkbox" class="chk-news-list" value="<?=$row['NIDX']?>"></td>
                                                    <td class="border"><?=$cntidx--?></td>
                                                    <td class="border"><?=htmlspecialchars($row['NMEDIA'])?></td>
                                                    <td class="border"><a href="#none" data-nidx="<?=$row['NIDX']?>" class="tr-content long_text"><?=htmlspecialchars($row['NTITLE'])?></a></td>
                                                    <td class="border"><a href="#none" data-nidx="<?=$row['NIDX']?>" class="tr-content long_text"><?=htmlspecialchars($row['NCONTENT'])?></a></td>
                                                    <td class="border"><?=$row['rdate']?></td>
                                                </tr>
                                            <?php
                                                }
                                            } else {
                                                echo '<tr><td colspan="6" class="border">등록된 기사가 없습니다.</td></tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </li>
                        <li class="conbottom">
                            <div class="iconWrap registWrap delete">
                                <button type="button" class="icon iconbg regist" id="btn-news-delete">선택삭제</button>
                            </div>
                            <nav class="pagenation">
                                <?=PrintPagingList($l_page, $l_last, $pagingSize)?>
                            </nav>
                        </li>
                    </ul>
                </div>
                <div id="layer-reg-form" class="modal"></div>
            </div>
        </div>
    </section>
</main>

<script type="text/javascript">
$(document).ready(function () {
    // 등록 모달
    $('#btn-reg').click(function () {
        $.post('newsRegi.php', function (frm) {
            $('#layer-reg-form').html(frm).show();
        });
    });

    // 수정 모달 열기
    $(document).on('click', '.tr-content', function () {
        const nidx = $(this).data("nidx");
        $.post('newsRegi.php', { nidx: nidx }, function (frm) {
            $('#layer-reg-form').html(frm).show();
        });
    });

    // 모달 닫기
    $(document).on('click', '#btn-reg-form-close, #news-reg-cancel', function () {
        $('#layer-reg-form').fadeOut();
    });

    $(document).on('click', '#layer-reg-form', function (e) {
        if (e.target.id === "layer-reg-form") {
            $('#layer-reg-form').fadeOut();
        }
    });

    // 등록
   $(document).on('click', '#news-regi', function (e) {
		e.preventDefault(); // 기본 동작 방지

		$.post('newsRegProc.php', $('#news-form').serialize(), function (response) {
			if (response.trim() == "1") {
				alert("등록되었습니다.");
				$('#layer-reg-form').fadeOut();
				location.reload();
			} else {
				alert("등록에 실패했습니다.");
			}
		});
	});

    // 수정
    $(document).on('click', '#news-edit', function () {
        $.post('newsUpdProc.php', $('#news-form').serialize(), function (response) {
            if (response > 0) {
                alert("수정되었습니다.");
                $('#layer-reg-form').fadeOut();
                location.reload();
            } else {
                alert("수정 실패: " + response);
            }
        });
    });

    // 체크박스 행 강조
    $(document).on('click', '.chk-news-list', function () {
        $(this).closest('tr').toggleClass('selected', $(this).is(':checked'));
    });

    // 선택 삭제
    $('#btn-news-delete').click(function () {
        if (confirm("선택한 기사를 삭제 하시겠습니까?")) {
            let ids = $('.chk-news-list:checked').map(function () {
                return $(this).val();
            }).get().join(',');

            if (!ids) {
                alert("선택된 기사가 없습니다.");
                return;
            }

            $.post('newsDelete.php', { newsids: ids }, function (result) {
                if (result === "200") {
                    alert("기사가 삭제되었습니다.");
                    location.reload();
                } else {
                    alert("삭제 실패: " + result);
                }
            });
        }
    });
});
</script>
</body>
</html>
