<?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_head.php'; ?>

<body class="">


    <?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_header.php'; ?>


    <div class="subWrap">

		<?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_quick.php'; ?>

        <?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_subVisual.php'; ?>

        <!-- <div class="titleArea">
            <h3 class="sub">프리미엄</h3>
            <h2 class="main" data-scroll="out" data-splitting="">Premium</h2>
        </div> -->

        <div class="container">

            <div class="inner">


                <article class="premium">
                    <div class="wrap">
                        <div class="titleWrap" data-aos="fade-up" data-aos-anchor-placement="top-center" data-aos-duration="1000" data-aos-offset="-150" data-aos-delay="">    
                            <p class="menuname splits" data-scroll="out" data-splitting="">PREMIUM</p>
                            <p class="explain splits" data-scroll="out" data-splitting="">성수 비전과 가치 담은 <b class="bold">비즈니스 DREAM 스페이스</b></p>
                        </div>
                        <ul class="listWrap">
                            <li class="listcon scroll-parallax" data-parallax="translateY" data-factor="-0.3" data-offset="0">
                                <div class="image scroll-parallax" data-parallax="translateX" data-factor="1" data-offset="0">
                                    <img src="/index/images/main_premium_img_01.jpg?v=<?=genTimeStamp()?>" class="" alt="">
                                </div>  
                                <div class="text scroll-parallax" data-parallax="translateX" data-factor="-3" data-offset="100">
                                    <b class="bold">편리한 광역교통</b>*<span class="text_con">2호선 성수역 도보 2분거리의  초역세권</span>
                                </div>  
                            </li>
                            <li class="listcon left scroll-parallax" data-parallax="translateY" data-factor="0.3" data-offset="0">
                                <div class="text scroll-parallax" data-parallax="translateY" data-factor="3" data-offset="100">
                                    <b class="bold">눈부신 미래가치</b>*<span class="text_con">도심속 창조 클러스터 성수동의 가치</span>
                                </div>  
                                <div class="image scroll-parallax" data-parallax="translateY" data-factor="-1" data-offset="0">
                                    <img src="/index/images/main_premium_img_02.jpg?v=<?=genTimeStamp()?>" class="" alt="">
                                </div>  
                            </li>
                            <li class="listcon scroll-parallax" data-parallax="translateY" data-factor="0.3" data-offset="0">
                                <div class="image scroll-parallax" data-parallax="translateX" data-factor="1" data-offset="0">
                                    <img src="/index/images/main_premium_img_03.jpg?v=<?=genTimeStamp()?>" class="" alt="">
                                </div>  
                                <div class="text scroll-parallax" data-parallax="translateX" data-factor="-3" data-offset="100">
                                    <b class="bold">새로운 스페이스</b>*<span class="text_con">특화설계, 옥상정원 등 최상의 업무공간</span>
                                </div>  
                            </li>
                            <li class="listcon left scroll-parallax" data-parallax="translateY" data-factor="0.3" data-offset="0">
                                <div class="text scroll-parallax" data-parallax="translateY" data-factor="3" data-offset="100">
                                    <b class="bold">성공적 투자가치</b>*<span class="text_con">각종 세제혜택, 금융혜택, 빠른 입주
                                </div> 
                                <div class="image scroll-parallax" data-parallax="translateY" data-factor="-1" data-offset="0">
                                    <img src="/index/images/main_premium_img_04.jpg?v=<?=genTimeStamp()?>" class="" alt="">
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
    .subVisual{
        margin-bottom:0;
    }
    .subWrap .inner{
        max-width:none;
    }
    .container{
        max-width:none;
        padding-bottom:0;
    }

    .premium{
        padding: 10% 0;
        background: url('../images/main_premium_bg3.jpg') center center / cover no-repeat fixed;
    }
    .premium .wrap{
        text-align: right;
        width: 1400px;
        margin: 0 auto;
    }
    .premium .titleWrap{
        display: flex;
        flex-direction: column;
        text-align: left;
        position: relative;
        margin-bottom: 5%;
    }
    .premium .titleWrap .menuname{
        font-weight: 200;
        font-size: 90px;
        margin-bottom: 1.25%;
        font-family: "Playfair Display";
    }
    .premium .titleWrap .explain{
        font-size: 24px;
        font-weight: 300;
        color: var(--main-color);
        letter-spacing: -1.5px;
    }
    .premium .content{
        width:95%;
        position: relative;
        margin: 0 auto;
    }
    .premium .listWrap{
        display: flex;
        flex-direction: column;
        gap: 100px;
    }
    .premium .listcon{
        display: flex;
        flex-direction: column;
        text-align: right;
        gap: 50px;
        align-items: flex-end;
    }
    .premium .listcon.left{
        text-align: left;
        flex-direction: row;
        align-items: center;
        gap: 40px;
        justify-content: center;
    }
    .premium .listcon .text{
        font-size: 20px;
        font-weight: 200;
        color: var(--main-color);
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .premium .listcon .text .bold{
        font-weight: 600;
        font-size: 300%;
        letter-spacing: -2px;
    }
    .premium .listcon .text .text_con{

    }
    .premium .listcon .image{
        position: relative;
        transition: 1s filter;
    }
    .premium .listcon.active .image{
        filter: grayscale(0);
    }

    @media (max-width:1400px){
    .subWrap .premium .wrap{
        max-width: calc(100% - 30px);
    }
    .subWrap .premium .titleWrap{
        text-align: center;
    }
    .subWrap .premium img{
        width: 100%;
    }
    .subWrap .premium .listcon{
        align-items: center;
    }
    .subWrap .premium .listcon.left{
        justify-content: flex-start;
        padding-left: 2.5%;
    }
    .subWrap .premium .listcon .image{
        width: 60%;
    }
    .subWrap .premium .listcon.left .image{
        width:40%;
    }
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
        padding:30% 0;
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