<? include $_SERVER["DOCUMENT_ROOT"].'/admin/inc/_head.php'; ?>
<? 

chkLoginAuth();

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
                    <h2 class="">웹사이트통계</h2>
                </div>
				<ul id="table-wrap" class="tableWrap">
					<li class="conheader commonPD">
						<div class="left calendarWrap">
                            <div class="flexWrap">
                                <h3 class="title">통계기간</h3>
                                <div class="date start">
                                    <input type="text" id="stats-sdate" class="icon calendar stats-calendar" value="<?=date('Y-m-d', strtotime("-7 days"))?>" size="5" readonly = true> ~
                                </div>
                                <div class="date end">
                                    <input type="text" class="icon calendar stats-calendar" id="stats-edate" value="<?=date('Y-m-d')?>" size="5" readonly = true>
                                </div>
                            </div>
                            <button type="button" class="icon srch" id="btn-stats">검색</button>
						</div>
					</li>
					
					<li class="btn_tabmenu">
						<dl>
							<dt>
                                <a href="#none" class="active btn_tabclick" data-stats="day">일별 통계</a>
                            </dt>
                            <dt>
                                <a href="#none" class="btn_tabclick" data-stats="month">월별 통계</a>
                            </dt>
							<dt>
                                <a href="#none" class="btn_tabclick" data-stats="time">시간대별 통계</a>
                            </dt>
                            <dt>
                                <a href="#none" class="btn_tabclick" data-stats="browser">브라우저별 통계</a>
                            </dt>
                            <dt>
                                <a href="#none" class="btn_tabclick" data-stats="os">접속기기 통계</a>
                            </dt>
						</dl>
					</li>
					<li class="table_boxWrap tabcontent">
						<div class="table_box" id="div-stats">
							<!-- <h2 class="tablename commonPD">접속 키워드</h2> -->
							
						</div>
					</li>            
				</ul>
			</div><!-- wrap -->

        </div>


    </section>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jsrsasign/8.0.20/jsrsasign-all-min.js"></script>

<script type="text/javascript">
$(document).ready(function () {
$('.btn_tabclick').eq(0).trigger('click');

});
$(document).on('click','.btn_tabclick',function(e){
	//tab active
	$('.btn_tabclick').removeClass("active");
	$(this).addClass("active");

	var stats = $(this).data("stats");
	getDatalist(stats);

});

$(document).on('click','#btn-stats',function(e){

var stats = $('.btn_tabclick.active').data("stats");
getDatalist(stats);

});

$(document).on('change','.stats-calendar',function(){
	$('#btn-stats').trigger('click');
});


$(function(){
	$.datepicker.setDefaults({
		dateFormat: 'yy-mm-dd',
		prevText: '이전 달',
		nextText: '다음 달',
		monthNames: ['1월', '2월', '3월', '4월', '5월', '6월', '7월', '8월', '9월', '10월', '11월', '12월'],
		monthNamesShort: ['1월', '2월', '3월', '4월', '5월', '6월', '7월', '8월', '9월', '10월', '11월', '12월'],
		dayNames: ['일', '월', '화', '수', '목', '금', '토'],
		dayNamesShort: ['일', '월', '화', '수', '목', '금', '토'],
		dayNamesMin: ['일', '월', '화', '수', '목', '금', '토'],
		showMonthAfterYear: true,
		yearSuffix: '년'
	});
	
});
$( "#stats-sdate" ).datepicker({
});
$( "#stats-edate" ).datepicker({
});

function getDatalist(stats){
	let endUrl = "";
	switch (stats)
	{
		case "day":
		endUrl = "getDateStats.php";
		break;
		case "month":
		endUrl = "getMonthStats.php"
		break;
		case "browser":
		endUrl = "getBrowserStats.php"
		break;
		case "os":
		endUrl = "getOsStats.php"
		break;
		case "time":
		endUrl = "getTimeStats.php"
		break;
	}


	$.ajax({
		url: endUrl,
		method: 'POST',
		data: {sdate : $('#stats-sdate').val(),edate : $('#stats-edate').val()},
		success: function (data) {
	
			$('#div-stats').html(data);
	
		 
		},
		fail:function(xhr,status,msg){
			alert(msg);
		}
	});
}


$(document).on('click','.td-date',function(e){
	let sdate = $(this).data('sdate');
	let edate = $(this).data('edate');
	let stats = $(this).data('stats');

	switch (stats)
	{
		case "day":
		endUrl = "getDateStats.php";
		break;
		case "month":
		endUrl = "getMonthStats.php"
		break;
		case "browser":
		endUrl = "getBrowserStats.php"
		break;
		case "os":
		endUrl = "getOsStats.php"
		break;
		case "time":
		endUrl = "getTimeStats.php"
		break;
	}


	$.ajax({
		url: endUrl,
		method: 'POST',
		data: {sdate : sdate,edate : edate},
		success: function (data) {
	
			$('#div-stats').html(data);
	
		 
		},
		fail:function(xhr,status,msg){
			alert(msg);
		}
	});


/*	$('#stats-sdate').val(sdate);
	$('#stats-edate').val(edate);
	getDatalist(stats);*/
});

$(document).on('click','.detail-view',function(e){
	let ldate = $(this).data("date");

	$.ajax({
		url: "getDetailStats.php",
		method: 'POST',
		data: {sdate : ldate},
		success: function (data) {
	
			$('#div-stats').html(data);
	
		 
		},
		fail:function(xhr,status,msg){
			alert(msg);
		}
	});



});


</script>








</div>
<!--// wrap-->