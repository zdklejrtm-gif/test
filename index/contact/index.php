<?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_head.php'; ?>

<body class="">


    <?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_header.php'; ?>


    <div class="subWrap">

		<?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_quick.php'; ?>

        <?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_subVisual.php'; ?>

        <!-- <div class="titleArea">
            <h3 class="sub">오시는길</h3>
            <h2 class="main" data-scroll="out" data-splitting="">Cotact us</h2>
        </div> -->

        <div class="container">

            <div class="inner" data-aos="fade-in" data-aos-anchor-placement="top-center" data-aos-duration="1000"
                data-aos-offset="-300" data-aos-delay="300">


                <!-- <img src="/index/images/info_intro.jpg?v=<?=genTimeStamp()?>" class="PC_V">
                <img src="/index/images/info_intro.jpg?v=<?=genTimeStamp()?>" class="MB_V">

                <div class="img_info">
                    <p class="info_con">※ 본 웹사이트에 사용된 CG, 일러스트, 이미지 등은 소비자의 이해를 돕기 위해 제작된 것으로 실제와 다소 차이가 있을 수 있으며, 사업과정 및 실제 시공에 따라 변경될 수 있습니다.</p>
                    <p class="info_con">※ 본 웹사이트의 표기된 모든 개발계획 및 예정사항 등은 추후 관계기관 혹은 지자체의 사정에 따라 변경 또는 취소될 수 있으며, 이는 당사와 무관합니다.</p>
                    <p class="info_con">※ 본 웹사이트에 사용된 이미지 및 내용은 소비자의 이해를 돕기 위한 것으로 실제와 차이가 있을 수 있으며 사업 및 인·허가 과정에서 변경 될 수 있습니다.</p>
                    <p class="info_con">※ 본 웹사이트의 이미지는 소비자의 이해를 돕기 위한 이미지컷이며 실제와 다를 수 있습니다. </p>
                </div> -->

                <article class="contact">
                    <div class="wrap">
                        <div class="titleWrap" data-aos="fade-up" data-aos-anchor-placement="top-center" data-aos-duration="1000" data-aos-offset="-500" data-aos-delay="">
                            <p class="menuname splits" data-scroll="out" data-splitting="">CONTACT US</p>
                        </div>
                        <ul class="listWrap">
                            <li class="listcon" data-aos="fade-up" data-aos-anchor-placement="top-center" data-aos-duration="1000" data-aos-offset="-500" data-aos-delay="">
                                <div class="image">
                                    <img src="/index/images/main_contact_img_01.jpg?v=<?=genTimeStamp()?>" alt="">
                                </div>
                                <div class="depthWrap">
									 <div class="depth">
										<div class="addWrap">
											<div class="subject">홍보관</div>
											<div class="add">서울특별시 성동구 성수동2가 317-1번지 1층</div>
										</div>
										<a href="https://naver.me/xktfMezA" target="_blank" class="link" title="홍보관 네이버지도 바로가기">
											<span class="text">홍보관 네이버지도</span>
											<i class="ico">
												<img src="/index/images/main_contact_arrow.png?v=<?=genTimeStamp()?>" alt="">
											</i>
										</a>
									</div>
									<div class="depth">
										<div class="addWrap">
											<div class="subject">현장</div>
											<div class="add">서울특별시 성동구 성수동2가 273-55</div>
										</div>
										<a href="https://map.naver.com/p/search/%EC%84%B1%EC%88%98%EB%93%9C%EB%A6%BC%EB%B9%8C%EB%93%9C/place/2143719517?c=15.00,0,0,0,dh&isCorrectAnswer=true&placePath=/home?from=map&fromPanelNum=1&additionalHeight=76&timestamp=202506161047&locale=ko&svcName=map_pcv5&searchText=%EC%84%B1%EC%88%98%EB%93%9C%EB%A6%BC%EB%B9%8C%EB%93%9C" target="_blank" class="link" title="현장 네이버지도 바로가기">
											<span class="text">현장 네이버지도</span>
											<i class="ico">
												<img src="/index/images/main_contact_arrow.png?v=<?=genTimeStamp()?>" alt="">
											</i>
										</a>
									</div>
								</div>
                            </li>
                        </ul>
                    </div>
                </article>


            </div>

        </div><!-- // container -->
    </div> <!-- subWrap -->

    <!-- <div id="top_scroll"><a href="javascript:gotop();"><img src="/index/images/ico_top.png?v=<?=genTimeStamp()?>" /></a></div> -->
	<?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_footer.php'; ?>


    <script type="text/javascript" src="/index/js/jquery.nice-select.js?v=<?=genTimeStamp()?>"></script>
	<script type="text/javascript" src="/index/js/common.js"></script>
    <script type="text/javascript" src="/index/js/ui.js?v=<?=genTimeStamp()?>"></script>

    <style>
        .subWrap{
            background: url(../images/main_premium_bg2.jpg) center center / cover no-repeat fixed;
            text-align:center;
        }
        .mainContent{
            background:transparent;
        }
        .subWrap .inner{
            background:transparent;
        }
        .mainContent .point{
            background:none;
        }
        .subWrap .inner{
            max-width:1400px;
        }
        .container{
            max-width:1400px;
            background:transparent;
        }
    </style>

    <style>
    .contact{
        padding: 7.5% 0;
        /* background: url(../images/main_premium_bg2.jpg) center center / cover no-repeat fixed; */
        color: #fff;
        font-weight: 200;
        position: relative;
    }
    .contact:before {
        content: "";
        width: 100%;
        height: 50%;
        background: var(--main-color);
        position: absolute;
        left: 0;
        bottom: 0;
    }
    .contact .wrap{
        margin:0 auto;
    }
    .contact .titleWrap{
        margin-bottom: 2.5%;
    }
    .contact .titleWrap .explain{
        font-size: 40px;
        margin-bottom: 0.5%;
    }
    .contact .titleWrap .menuname{
        font-family: "Playfair Display";
        font-weight: 200;
        font-size: 90px;
        margin-bottom: 1.25%;
        color:var(--main-color);
    } 
    .contact .listWrap{
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 50px;
    }
    .contact .listWrap .listcon{
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .contact .listWrap .listcon .image{
        margin-bottom: 5%;
        border: 5px solid var(--main-color);
    }
    .contact .listWrap .listcon .depthWrap {
        display: flex;
        width: 100%;
        justify-content: center;
		gap:40px;
    }
    .contact .listWrap .listcon  .depth{
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .contact .listWrap .listcon .addWrap{
        margin-bottom: 5%;
        display: flex;
        font-size: 22px;
        flex-direction: column;
    }
    .contact .listWrap .listcon .addWrap .subject{
        font-weight: 700;
        margin-bottom: 10px;
    }
    .contact .listWrap .listcon .addWrap .add{

    }
    .contact .listWrap .listcon .link{
        color: #fff;
        border: 1px solid #fff;
        border-radius: 30px;
        padding: 15px 30px;
        display: flex;
        justify-content: space-between;
        font-size: 18px;
        transition: 0.75s all;
        font-weight: 300;
        min-width: 250px;
    }
    .contact .listWrap .listcon .link:hover{
        background: #313131;
    }
    .contact .listWrap .listcon .link .text {
        margin-right: 30px;
    }
    .contact .listWrap .listcon .link .ico{

    }

    @media (max-width:1080px){
    html,body{
        width:100%;
        height:100%;
    }
    .mainWrap{
        width: 100%;
    }
    .mainWrap img{
        width:100%;
    }
    .slick-slide img.PC_V{
        display: none;
    }
    .slick-slide img.MB_V{
        display: block;
    }

    .mainWrap{
        overflow: hidden;
    }

    .mainVisual{
        margin-top: 80px;
        width: 100%;
        height: calc(100vh - 80px);
    }
    .mainVisual .content{
        
    }
    .mainVisual .main_intro .wrap{
        width: 100%;
        height: 100%;
        /* animation: main_intro_wrap 0.5s 4.75s forwards; */
        animation: none;
    }
    .mainVisual.active_show .main_intro .name .char{
        animation-delay: calc(4500ms + 100ms * var(--char-index));
    }
    .mainVisual .main_intro .slogan{
        width: 80%;
    }
    .mainVisual .main_intro .image{
    }
    .mainVisual .main_intro .image_con._04{
    }
    .mainVisual .main_intro .image_con._05{
        /* display: none; */
    }
    .mainVisual .main_intro .image_con._06{
        background: url(../images/mainVisual_bg.jpg) center bottom / cover no-repeat;
        animation: fadeIn 1s 4s forwards;
    }
    .mainVisual .main_intro .name{
        left: auto;
        text-align: center;
    }
    .mainVisual .main_intro .image{
    }
    .mainVisual .main_intro .mainslogan{
        width: 80%;
        justify-content: center;
        margin: 0 auto;
        gap: 10px;
    }
    .mainVisual .main_intro .mainslogan_con._01{
        top:2.25px;
    }
    .main_scrolldown{
        animation-delay: 7s;
    }

    .subWrap .premium{
        padding: 15% 0;
    }
    .subWrap .premium .titleWrap{
        margin-bottom: 15%;
    }
    .subWrap .premium .titleWrap .menuname{
        font-size: 60px;
    }
    .subWrap .premium .titleWrap .explain{
        font-size: 20px;
    }
    .subWrap .premium .listcon .text{
        font-size: 16px;
    }

    .subWrap .location{
        padding: 15% 0;
    }
    .subWrap .location .titleWrap{
        margin-bottom: 15%;
    }
    .subWrap .location .titleWrap .menuname{
        font-size: 60px;
    }
    .subWrap .location .titleWrap .explain{
        font-size: 20px;
    }
    .subWrap .location .content{
    }
    .subWrap .location .listWrap {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
    }
    .subWrap .location .listcon{
        padding:12.5% 5%;
    }

    .subWrap .point{
        padding: 15% 0;
    }
    .subWrap .point .titleWrap {
        margin-bottom: 15%;
    }
    .subWrap .point .wrap{
        max-width: calc(100% - 30px);
    }
    .subWrap .point .listWrap{
        grid-template-columns: repeat(2, 1fr);
        gap: 60px 20px;
    }
    .subWrap .point .listcon:nth-child(2),
    .subWrap .point .listcon:nth-child(3),
    .subWrap .point .listcon:nth-child(5){
        top: 25%;
    }
    .subWrap .point .listcon:nth-child(2){
        order:5;
        top:0;
    }
    .subWrap .point .listcon:nth-child(2n){

    }
    .subWrap .point .listcon .image img{
        width: 100%;
    }

    .subWrap .contact{
        padding: 15% 0;
    }
    .subWrap .contact .titleWrap {
        margin-bottom: 15%;
    }
    .subWrap .contact:before{
    }
    .subWrap .contact .wrap{
        width: 80%;
    }
    .subWrap .contact .titleWrap{
        margin-bottom: 10%;
    }
    .subWrap .contact .listWrap{
        flex-direction: column;
    }
	.contact .listWrap .listcon .depthWrap{
		flex-direction: column;
	}
}
@media (max-width:640px){
    .mainVisual .main_intro .name{
        font-size: 7vw;
    }
    .mainVisual .main_intro .slogan:after{
        bottom:5px;
    }
    .mainVisual .main_intro .slogan:before{
        bottom:0px;
    }

    .subWrap .premium .titleWrap .menuname{
        font-size: 10vw;
    }
    .subWrap .premium .titleWrap .explain {
        font-size: 3.6vw;
    }
    .subWrap .premium .listcon.left{
        gap:0;
        padding:0;
    }
    .subWrap .premium .listcon .text{
        font-size: 3vw;
        padding-right:7.5%;
    }
    .subWrap .premium .listcon .text .bold{
        font-size: 200%;
    }
    .subWrap .premium .listcon .image{
        width: 80%;
    }
    .subWrap .premium .listcon.left .image{
        width: 50%;
    }

    .subWrap .location .titleWrap .menuname{
        font-size: 10vw;
    }
    .subWrap .location .titleWrap .explain {
        font-size: 3.6vw;
    }
    .subWrap .location .content{
        width: calc(400px * 4);
    }
    .subWrap .location .listcon{
        min-width: 380px;
    }
    .subWrap .location .listcon .text .en{
        font-size: 5vw;
    }
    .subWrap .location .listcon .text .title_con{
        font-size: 5vw;
    }
    .subWrap .location .listcon .text .title_con .ico img{
        height: 3vh;
    }
    .subWrap .location .listcon .text .explain{
        font-size: 3.2vw;
    }

    .subWrap .point .titleWrap .menuname{
        font-size: 10vw;
    }
    .subWrap .point .titleWrap .explain {
        font-size: 3.6vw;
    }
    .subWrap .point .listcon .title{
        font-size: 3.4vw;
    }

    .subWrap .contact .titleWrap .explain{
        font-size: 5vw;
    }
    .subWrap .contact .titleWrap .menuname{
        font-size: 8vw;
    }
    .subWrap .contact .listWrap .listcon .addWrap{
        font-size: 3.4vw;
    }
    .subWrap .contact .listWrap .listcon .link{
        font-size: 3.2vw;
        min-width: auto;
    }
    .subWrap .contact .listWrap .listcon .link .text{
        margin-right: 20px;
    }
    .subWrap .contact .listWrap .listcon .link .ico{
        width: 30px;
    }
}
    </style>


</body>

</html>