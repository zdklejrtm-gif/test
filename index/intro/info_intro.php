<?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_head.php'; ?>

<body class="">


    <?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_header.php'; ?>


    <div class="subWrap">

		<?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_quick.php'; ?>

        <?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_subVisual.php'; ?>

        <div class="titleArea">
            <h3 class="sub">사업개요</h3>
            <h2 class="main" data-scroll="out" data-splitting="">Summary</h2>
        </div>

        <div class="container">

            <div class="inner" data-aos="fade-in" data-aos-anchor-placement="top-center" data-aos-duration="1000"
                data-aos-offset="-300" data-aos-delay="300">


                <img src="/index/images/info_intro.jpg?v=<?=genTimeStamp()?>" class="PC_V">
                <img src="/index/images/info_intro.jpg?v=<?=genTimeStamp()?>" class="MB_V">

                <div class="img_info">
                    <p class="info_con">※ 본 웹사이트에 사용된 CG, 일러스트, 이미지 등은 소비자의 이해를 돕기 위해 제작된 것으로 실제와 다소 차이가 있을 수 있으며, 사업과정 및 실제 시공에 따라 변경될 수 있습니다.</p>
                    <p class="info_con">※ 본 웹사이트의 표기된 모든 개발계획 및 예정사항 등은 추후 관계기관 혹은 지자체의 사정에 따라 변경 또는 취소될 수 있으며, 이는 당사와 무관합니다.</p>
                    <p class="info_con">※ 본 웹사이트에 사용된 이미지 및 내용은 소비자의 이해를 돕기 위한 것으로 실제와 차이가 있을 수 있으며 사업 및 인·허가 과정에서 변경 될 수 있습니다.</p>
                    <p class="info_con">※ 본 웹사이트의 이미지는 소비자의 이해를 돕기 위한 이미지컷이며 실제와 다를 수 있습니다. </p>
                </div>


            </div>

        </div><!-- // container -->
    </div> <!-- subWrap -->

    <!-- <div id="top_scroll"><a href="javascript:gotop();"><img src="/index/images/ico_top.png?v=<?=genTimeStamp()?>" /></a></div> -->
	<?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_footer.php'; ?>


    <script type="text/javascript" src="/index/js/jquery.nice-select.js?v=<?=genTimeStamp()?>"></script>
	<script type="text/javascript" src="/index/js/common.js"></script>
    <script type="text/javascript" src="/index/js/ui.js?v=<?=genTimeStamp()?>"></script>


</body>

</html>