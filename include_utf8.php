<?
$SiteName = "성수 드림빌드 지식산업센터";

Function genTimeStamp() {
	$microtime = microtime(true);
    $milliseconds = sprintf("%03d", ($microtime - floor($microtime)) * 1000);
    return date('YmdHis') . $milliseconds;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function chkLogin() {
    if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
        header("Location: /admin/common/loginFrm.php");
        exit;
    }
}

function PrintPagingList($current_page, $total_page, $page_block_size){
	
	
	$l_BeginBlockPageNumber = (  intval((($current_page - 1) / $page_block_size))  * $page_block_size) + 1;
	$l_EndBlockPageNumber = ( intval((($current_page - 1) / $page_block_size)) * $page_block_size) + $page_block_size;
	


	If ($l_EndBlockPageNumber > $total_page){
		$l_EndBlockPageNumber = $total_page;
	}


	$l_GotoPageNumber = ($current_page - 1);

	
	if($l_GotoPageNumber > 0 ){

		echo "<div class='iconWrap pageWrap'><button class='icon sidebutton prev' onclick='goList(" .$l_GotoPageNumber. ");' ><span></span>이전</button></div>";


	}else{

		echo "<div class='iconWrap pageWrap'><button class='icon sidebutton prev' ><span></span>이전</button></div>";
	}



	for ($l_GotoPageNumber = $l_BeginBlockPageNumber; $l_GotoPageNumber <= $l_EndBlockPageNumber; $l_GotoPageNumber++) {
		if($l_GotoPageNumber == intval($current_page)){

			echo "<button class='icon pageItem active' onclick='goList(" .$l_GotoPageNumber. ");'>" .$l_GotoPageNumber. "</button>";
			
		}else{
			
			echo "<button class='icon pageItem' onclick='goList(" .$l_GotoPageNumber. ");'>" .$l_GotoPageNumber. "</button>";
			
		}

		
		
	}

	///	다음페이지로 이동
	$l_GotoPageNumber = ($current_page + 1);
	If ($l_GotoPageNumber <= $total_page) {
		echo "<div class='iconWrap pageWrap'><button class='icon sidebutton next' onclick='goList(" .$l_GotoPageNumber. ");' ><span></span>다음</button></div>";
	}else{ 
		echo "<div class='iconWrap pageWrap'><button class='icon sidebutton next' ><span></span>다음</button></div>";
	}


}


?>
