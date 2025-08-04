<header id="header" class="opaque fixed sub_header bl_txt">
    <div class="header-anim">
        <div class="header-container">
            <div class="header-inner">
                <h1 class="logo"><a href="/index/"><?=$SiteName?></a></h1>
                <nav id="nav">
                    <ul class="gnb">
                        <li><a href="/index/intro/info_intro.php"><span id="cate1">사업개요</span></a></li>
                        <li><a href="/index/location/"><span id="cate2">입지환경</span></a></li>
                        <li><a href="/index/premium/"><span id="cate3">프리미엄</span></a></li>
                        <li><a href="/index/point/"><span id="cate4">특장점</span></a></li>
						<li><a href="/index/space/"><span id="cate7">공간안내</span></a></li>
                        <li><a href="/index/contact/"><span id="cate5">오시는길</span></a></li>
                        <li><a href="/index/cs/customer.php"><span id="cate6">관심고객등록</span></a></li>
                    </ul>
                </nav>
                <div class="utils">
                    <ul class="menu">
                        <li>
                            <div class="tel">
                                <img src="/index/images/tel_pc.png?v=<?=genTimeStamp()?>" style="margin-right: 10px;" alt="">1522-3088
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- <div class="gnb-sub-menus" id="gnbSubMenus" style="">
            <div class="backdrop"></div>
            <div class="gnb-sub-menus-container">
                <div class="menus">
                    <ul>
                        <li>
                            <ul class="sub-menu">
                                <li><a href="/index/intro/info_intro.php"><span>사업개요</span></a></li>
                                <li><a href="void(0);" onclick="alert('준비중입니다');return false;"><span>브랜드소개</span></a></li>
                                <li><a href="/index/intro/map.php"><span>오시는길</span></a></li>
                            </ul>
                        </li>
                        <li>
                            <ul class="sub-menu">
                                <li><a href="/index/cs/customer.php"><span>관심고객등록</span></a></li>
                                <li><a href="/index/cs/cs_news.php"><span>언론보도</span></a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div> -->


</header>




<div class="header_m">
    <div class="inner">
        <div class="logo"><a href="/index/"><?=$SiteName?></a></div>
        <button class="btn_mobileMenu">
            <span>버튼</span>
            <span>버튼</span>
            <span>버튼</span>
        </button>
		<div class="ico_tel"><a href="tel:1522-3088" ><img src="/index/images/ico_tel_m.png?v=<?=genTimeStamp()?>"  id="ico-tel"></a></div>
        <div class="mobileMenu">
            <div class="menuwrap wow slideInLeft" data-wow-delay="100ms" data-wow-duration="0.5s">
                <div class="logo_w"><img src="/index/images/logo.png?v=<?=genTimeStamp()?>"></div>
                <ul>
                    <li class="menu_head">
                        <a href="/index/intro/info_intro.php"><span>사업개요</span></a>
                    </li>
                    <li class="menu_head">
                        <a href="/index/location/"><span>입지환경</span></a>
                    </li>
                    <li class="menu_head">
                        <a href="/index/premium/"><span>프리미엄</span></a>
                    </li>
                    <li class="menu_head">
                        <a href="/index/point/"><span>특장점</span></a>
                    </li>
					 <li class="menu_head">
                        <a href="/index/space/"><span>공간안내</span></a>
                    </li>
                    <li class="menu_head">
                        <a href="/index/contact/"><span>오시는길</span></a>
                    </li>
                    <li class="menu_head">
                        <a href="/index/cs/customer.php"><span>관심고객등록</span></a>
                    </li>
                    <!-- <li class="menu_head"><a><span>홍보센터</span></a><img src="/index/images/ico_arrow_down_m.png" class="ico_arrow" / ></li>
                    <div class="menu_body">
                        <a href="/index/cs/customer.php"><span>관심고객등록</span></a>
                        <a href="/index/cs/cs_news.php"><span>언론보도</span></a>
                    </div> -->
                </ul>
                <div class="close"><a href="#none">X 닫기</a></div>
            </div>
            <div class="underlayer wow fadeIn" data-wow-delay="100ms" data-wow-duration="0.5s"></div>
        </div>
    </div>
</div>
<!-- // header_m -->