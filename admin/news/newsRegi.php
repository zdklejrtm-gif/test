<? require_once($_SERVER["DOCUMENT_ROOT"]."/include_utf8.php"); ?>

<?php
require_once($_SERVER["DOCUMENT_ROOT"]."/include_utf8.php");
include $_SERVER['DOCUMENT_ROOT'].'/admin/inc/dbconn.php'; // DB 연결

// nidx가 넘어온 경우 -> 수정 모드
$nidx = $_POST['nidx'] ?? null;

$nmedia = $ntitle = $ncontent = $nurl = '';

if ($nidx) {
    $sql = "SELECT * FROM TBL_NEWS WHERE NIDX = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $nidx);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $nmedia = $row['NMEDIA'];
        $ntitle = $row['NTITLE'];
        $ncontent = $row['NCONTENT'];
        $nurl = $row['NURL'];
    }
}
?>

<!-- Modal content -->

<div class="modal-content registWrap">
	<span class="close" id="btn-reg-form-close">&times;</span>
	<div class="titlename">
		<h2 class="">언론 홍보</h2>
		
	</div>
	<div class="content">
	<?php
	// newsRegi.php
	?>
	

    <form id="news-form" method="post" action="newsRegProc.php">
	<input type="hidden" name="sitecd" value="<?=$SiteCode?>"> <!-- 필요한 경우 수정 -->

		<ul class="box_wrap">
			<li>
				<span class="left">매체사</span>
				<span class="right"><label>
					<textarea name="nmedia" placeholder="매체사를 입력하여 주세요." class="icon regist"><?=htmlspecialchars($nmedia)?></textarea>
				</label></span>
			</li>
			<li>
				<span class="left">제목</span>
				<span class="right"><label>
					<textarea name="ntitle" placeholder="제목을 입력하여 주세요." class="icon regist"><?=htmlspecialchars($ntitle)?></textarea>
				</label></span>
			</li>
			<li>
				<span class="left">내용</span>
				<span class="right"><label>
					<textarea name="ncontent" placeholder="내용을 입력하여 주세요." class="icon regist textcon"><?=htmlspecialchars($ncontent)?></textarea>
				</label></span>
			</li>
			<li>
				<span class="left">링크URL</span>
				<span class="right"><label>
					<textarea name="nurl" placeholder="http:// 를 포함하여 주세요." class="icon regist"><?=htmlspecialchars($nurl)?></textarea>
				</label></span>
			</li>
			<li class="conbottom">
				<div class="iconWrap registWrap">
					<button type="button" class="icon regist close" id="news-reg-cancel">취소</button>
				</div>
				<div class="iconWrap registWrap">
					<!-- id를 고정으로 변경 -->
					<button type="button" class="icon regist close submit" id="news-regi">등록</button>
					<!-- <button type="button" id="news-regi">등록</button> -->
				</div>
			</li>
		</ul>   
	</form>
	</div>
</div>
<!--// Modal content -->

<!-- <script>
document.getElementById('news-regi').addEventListener('click', function () {
  document.getElementById('news-form').submit();
});
</script> -->