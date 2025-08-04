<? include $_SERVER["DOCUMENT_ROOT"].'/admin/inc/_head.php'; ?>

<?php


chkLogin();

$host = "localhost";
$user = "ssdb1";
$password = "master12!@";
$database = "ssdb1_godohosting_com";

$conn = new mysqli($host, $user, $password, $database);
$conn->set_charset("utf8");

// 파라미터 받기
$searchCate = $_GET['searchCate'] ?? '';
$searchVal = $_GET['searchVal'] ?? '';

// 조건 만들기
$sql_where = '';
if (!empty($searchCate) && $searchVal !== '') {
    $searchValEscaped = $conn->real_escape_string($searchVal);
    if ($searchCate === 'n') {
        $sql_where = "WHERE name LIKE '%$searchValEscaped%'";
    } elseif ($searchCate === 'p') {
        $sql_where = "WHERE phone LIKE '%$searchValEscaped%'";
    }
}

$pageSize = 10; // 한 페이지에 보여줄 항목 수
$pagingSize = 5; // 페이지네이션 버튼 개수
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;

$startIndex = ($currentPage - 1) * $pageSize;

// 전체 데이터 수 구하기 (총 페이지 수 계산에 필요)
$sql_total = "SELECT COUNT(*) as total FROM submissions2 $sql_where";
$result_total = $conn->query($sql_total);
$row_total = $result_total->fetch_assoc();
$totalRowCount = $row_total['total'];

$l_last = ceil($totalRowCount / $pageSize);
$l_page = $currentPage;

// 실제 데이터 가져오기 (LIMIT 추가된 메인 쿼리)
$sql = "SELECT id, name, phone, sido, sgg, emd, age, sex, reg_Date 
        FROM submissions2 
        $sql_where 
        ORDER BY id DESC 
        LIMIT $startIndex, $pageSize";
$result = $conn->query($sql);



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
                    <h2 class="">관심고객</h2>
                    
                </div>
                <div class="content">
					<input type="hidden" id="input-search-cate" value="<?=$searchCate?>">
                    <ul id="table-wrap" class="tableWrap">
                        <li class="conheader">
                            <div class="left">
							
                                <div class="iconWrap srchWrap">
								 <form id="seach-frm" method="get" >
                                    <label for="">
									<select name="searchCate" class="icon srch" id="sel-search-cate">
                                         <option value="n">이름</option>
										<option value="p">휴대폰</option>
                                    </select>
									</label>
                                    <label for="">
                                        <input type="text" class="icon srch"  name="searchVal" id="input-search-val" title="" value="<?=$searchVal?>" placeholder="이름 및 휴대폰을 검색" size="15">
                                    </label>
								</form>
                                </div>
                            </div>
                            <div class="right">
                            <!--    <div class="iconWrap registWrap">
                                    <i>아이콘</i>
                                    <button type="button" class="icon iconbg regist btn-reg" id="btn-reg">등록하기</button>
                                </div> -->
                                <div class="iconWrap excelWrap">
                                    <i>아이콘</i>
                                    <a href="exList.php" class="icon iconbg excel" id="">엑셀파일다운받기</a>
                                </div>
                            </div>
                        </li> 
                        <li class="table_boxWrap tabcontent">
                            <div class="table_box">
                                <!-- <h2 class="tablename commonPD">접속 키워드</h2> -->
                                <div class="scroll">

								 <table summary="리스트" class="list">
									<colgroup>
										
                                            <col style="width:5%">
                                            <col style="width:5%">
                                            <col style="width:15%">
                                            <col style="width:15%">
                                            <col style="width:auto">
											<col style="width:10%">
											<col style="width:10%">
                                            <col style="width:15%">
									</colgroup>
									<thead>
									<tr>
										<th class="border">선택</th>
										<th class="border">No</th>
										<th class="border">이름</th>
										<th class="border">휴대폰</th> 
										<th class="border">주소</th>  
										<th class="border">연령대</th>  
										<th class="border">성별</th>  
						
										<th class="border">등록일</th>      
									</tr>
									</thead>
									<tbody>

                                   <?php
									if ($result && $result->num_rows > 0) {
										$no = $totalRowCount - ($currentPage - 1) * $pageSize;
										while ($row = $result->fetch_assoc()) {
											echo "<tr>";
											echo "<td class='border'><input type='checkbox' class='chk-app-list' name='selected[]' value='" . $row['id'] . "'></td>";
											echo "<td class='border'>" . $no-- . "</td>";
											echo "<td class='border'>" . htmlspecialchars($row['name']) . "</td>";
											echo "<td class='border'>" . htmlspecialchars($row['phone']) . "</td>";
											echo "<td class='border'>" . htmlspecialchars($row['sido'] . ' ' . $row['sgg'] . ' ' . $row['emd']) . "</td>";
											echo "<td class='border'>" . htmlspecialchars($row['age']) . "</td>";
											echo "<td class='border'>" . htmlspecialchars($row['sex']) . "</td>";
											echo "<td class='border'>" . date("Y-m-d", strtotime($row['reg_Date'])) . "</td>";
											echo "</tr>";
										}
									} else {
										echo "<tr><td colspan='6' style='text-align:center;'>등록된 고객이 없습니다.</td></tr>";
									}
									?>
										</tbody>
								</table>

                                    
                                </div>
                            </div>
                        </li>
                        <li class="conbottom">
                            <div class="iconWrap registWrap delete">
                                <button type="button" class="icon iconbg regist" id="btn-delete">선택삭제</button>
                            </div>
                            <nav class="pagenation">                               
								<?php PrintPagingList($l_page, $l_last, $pagingSize); ?>
                            </nav>
                        </li>
                    </ul>
                </div>
                <!-- The Modal -->


               
            </div>
        </div>


    </section>
</main>


<script type="text/javascript">
$(document).ready(function(){
var sCate = $('#input-search-cate').val();

	if(sCate != ""){
		$('#sel-search-cate').val(sCate);
	}

});

$(document).on('keyDown','#input-search-val',function(e){
	if( e.which == 13 ) {
		$('#seach-frm').submit();
	}
});

$(document).on('click','#btn-delete',appDelete);


function appDelete(){
if(confirm("선택한 관심고객을 삭제 하시겠습니까?")){
	 var ArrIds ="";
	 var chkcount = 0;
        $('.chk-app-list:checked').each(function () {
            ArrIds += $(this).val()+", ";
			chkcount += 1;
        });
		ArrIds = ArrIds.substring(0,ArrIds.lastIndexOf(','));
		
		if (chkcount === 0){
			alert("선택된 고객이 없습니다.");
			return;
		}


		$.ajax({
            url: 'csDelete.php',
            method: 'POST',
            data: {
                appids: ArrIds
            },
            success: function (result) {
                if (result){
					alert("선택한 고객이 삭제되었습니다.")
                }
				location.reload();
             
            }
        });


	}

}





function goList (Page_Number)
{
	location.href = replaceQuery ('page', Page_Number,'');
}

function replaceQuery (Query_Key, Query_Value,tmpquery)
{
	var l_QueryString 
	if (tmpquery != ''){
	l_QueryString = tmpquery;		
	}else{
	l_QueryString = location.search.substr (1);
	}

	var l_QueryList = l_QueryString.split ('&');
	var l_Key = '';
	var l_ReplaceFlag = false;
	if (l_QueryString == '')
	{
		return '?' + Query_Key + '=' + Query_Value;
	}
	for (var l_Loop = 0, l_Count = l_QueryList.length; l_Loop < l_Count; l_Loop++)
	{
		l_Key = l_QueryList [l_Loop].substring (0, l_QueryList [l_Loop].indexOf ('='));
		if (l_Key == Query_Key)
		{
			l_QueryList [l_Loop] = l_Key + '=' + Query_Value;
			l_ReplaceFlag = true;
			break;
		}
	}

	l_QueryString = l_QueryList.join ('&');
	if (!l_ReplaceFlag)
	{
		l_QueryString += ('&' + Query_Key + '=' + Query_Value);
	}

	return '?' + l_QueryString;
}
</script>

</html>