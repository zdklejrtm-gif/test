<?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_head.php'; ?>

<body class="">


    <?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_header.php'; ?>


    <div class="subWrap">

		<?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_quick.php'; ?>

        <?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_subVisual.php'; ?>

        <div class="titleArea">
            <h3 class="sub">공간안내</h3>
            <h2 class="main" data-scroll="out" data-splitting="">Space Info</h2>
        </div>

        <div class="container">

            <div class="inner" data-aos="fade-in" data-aos-anchor-placement="top-center" data-aos-duration="1000"
                data-aos-offset="-300" data-aos-delay="300">


				<input type="hidden" id="tab-index" value="<?php echo isset($_REQUEST['idx']) ? htmlspecialchars($_REQUEST['idx']) : ''; ?>">

				<ul class="tabmenu w6">
					<li class="sub-tab" data-tabid="tabs-0">1F</li>
					<li class="sub-tab mg_t4" data-tabid="tabs-1">2F</span></li>
					<li class="sub-tab mg_t4" data-tabid="tabs-2">3F</span></li>
					<li class="sub-tab mg_t4" data-tabid="tabs-3">4F</span></li>
					<li class="sub-tab mg_t4" data-tabid="tabs-4">5-13F</span></li>
					<li class="sub-tab mg_t4" data-tabid="tabs-5">14-15F</span></li>
					<div class="cl_b"></div>
				</ul>


				<div id="tabs-0" class="tab-content disN">
					<img src="/index/images/space_info_1.jpg?v=<?=genTimeStamp()?>" class="">
				</div> 
				<div id="tabs-1" class="tab-content disN">
					<img src="/index/images/space_info_2.jpg?v=<?=genTimeStamp()?>" class="">
				</div> 
				<div id="tabs-2" class="tab-content disN">
					<img src="/index/images/space_info_3.jpg?v=<?=genTimeStamp()?>" class="">
				</div> 
				<div id="tabs-3" class="tab-content disN">
					<img src="/index/images/space_info_4.jpg?v=<?=genTimeStamp()?>" class="">
				</div> 
				<div id="tabs-4" class="tab-content disN">
					<img src="/index/images/space_info_5.jpg?v=<?=genTimeStamp()?>" class="">
				</div> 
				<div id="tabs-5" class="tab-content disN">
					<img src="/index/images/space_info_6.jpg?v=<?=genTimeStamp()?>" class="">
				</div> 

                <!-- <div class="img_info">
                    <p class="info_con">※ 본 웹사이트에 사용된 CG, 일러스트, 이미지 등은 소비자의 이해를 돕기 위해 제작된 것으로 실제와 다소 차이가 있을 수 있으며, 사업과정 및 실제 시공에 따라 변경될 수 있습니다.</p>
                    <p class="info_con">※ 본 웹사이트의 표기된 모든 개발계획 및 예정사항 등은 추후 관계기관 혹은 지자체의 사정에 따라 변경 또는 취소될 수 있으며, 이는 당사와 무관합니다.</p>
                    <p class="info_con">※ 본 웹사이트에 사용된 이미지 및 내용은 소비자의 이해를 돕기 위한 것으로 실제와 차이가 있을 수 있으며 사업 및 인·허가 과정에서 변경 될 수 있습니다.</p>
                    <p class="info_con">※ 본 웹사이트의 이미지는 소비자의 이해를 돕기 위한 이미지컷이며 실제와 다를 수 있습니다. </p>
                </div> -->


            </div>

        </div><!-- // container -->
    </div> <!-- subWrap -->

    <!-- <div id="top_scroll"><a href="javascript:gotop();"><img src="/index/images/ico_top.png?v=<?=genTimeStamp()?>" /></a></div> -->
	<?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_footer.php'; ?>


    <script type="text/javascript" src="/index/js/jquery.nice-select.js?v=<?=genTimeStamp()?>"></script>
	<script type="text/javascript" src="/index/js/common.js"></script>
    <script type="text/javascript" src="/index/js/ui.js?v=<?=genTimeStamp()?>"></script>

	<script type="text/javascript">
	$(document).on('click','.sub-tab',function(e){
		//tab active
		$('.sub-tab').removeClass("active");
		$(this).addClass("active");

		var tabId = $(this).data("tabid");
		$('.tab-content').hide();
		$('#'+tabId).fadeIn(1000);
	});

	$(document).ready(function(){
		var tabIndex = $('#tab-index').val();
		if (tabIndex === ""){
			tabIndex = 0
		}

		$('.sub-tab').eq(tabIndex).trigger("click");
	
	});

	</script>


</body>

</html>