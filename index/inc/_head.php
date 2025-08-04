<?php include $_SERVER["DOCUMENT_ROOT"].'/include_utf8.php'; ?>
<!doctype html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title><?=$SiteName?></title>
<link rel="icon" type="image/png" href="">
<meta name="description" content="성수역 도보 2분 초역작, 서울 3대 업무지구 쾌속 연결. 창조 비즈니스 클러스터의 거점 드림빌드성수에서 새로운 비즈니스를 시작하세요.">
<meta name="title" content="<?=$SiteName?>">
<meta content='<?=$SiteName?>' name='keyword'>
<!-- <meta name='description' content='사업개요,입지환경,프리미엄,특장점,공간안내,오시는길,관심고객등록'>  -->
<meta property="og:type" content="website">
<meta property="og:title" content='<?=$SiteName?>'>
<meta property="og:description" content='성수역 도보 2분 초역작, 서울 3대 업무지구 쾌속 연결. 창조 비즈니스 클러스터의 거점 드림빌드성수에서 새로운 비즈니스를 시작하세요.'>
<meta property="og:image" content="/index/images/ogimage.jpg">
<meta property="og:url" content='https://드림빌드성수.com'>
<meta property="al:web:url" content='https://드림빌드성수.com'>
<meta http-equiv="X-UA-Compatible" content="IE=Edge" >
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="index, follow">
<meta name="keywords" content="성수 드림빌드 지식산업센터,드림빌드성수, 성수역, 비즈니스스페이스, 오피스텔, 성수동">
<meta name="author" content="성수 드림빌드 지식산업센터">

<!-- <link rel="canonical" href='https://드림빌드성수.com'> -->
<?php
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$domain = $_SERVER['HTTP_HOST'];
$uri = $_SERVER['REQUEST_URI'];
$canonical = $protocol . $domain . strtok($uri, '?');
?>
<link rel="canonical" href="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8'); ?>">

<link rel="stylesheet" type="text/css" href="/index/css/font.css">       
<link rel="stylesheet" type="text/css" href="/index/css/style.css?v=<?=genTimeStamp()?>">
<link rel="stylesheet" type="text/css" href="/index/css/header.css?v=<?=genTimeStamp()?>">      
<link rel="stylesheet" type="text/css" href="/index/css/animate.css">       
<link rel="stylesheet" type="text/css" href="/index/css/slick.css">
<link rel="stylesheet" type="text/css" href="/index/css/slick-theme.css">    
<link rel="stylesheet" type="text/css" href="/index/css/aos.css">    
<link rel="stylesheet" type="text/css" href="/index/css/splitting.css">
<script src="/index/js/jquery.1.12.4.js"></script>     
<script src="/index/js/jquery-ui.min.js"></script>
<script src="/index/js/imageMapResizer.min.js"></script> 
<script src="/index/js/slick.min.js"></script>  
<script src="/index/js/jquery.easing.1.3.js"></script>    
<script src="/index/js/aos.js"></script>
<script src="/index/js/wow.js"></script>
<script src="/index/js/jquery.rwdImageMaps.js"></script>
<script src="/index/js/jquery.rwdImageMaps.min.js"></script>
<script src="/index/js/splitting.js"></script>


    <script>
    $(window).load(function(){
        if($('map').length > 0){
            $.each($('map'), function(i,v){
                $(v).imageMapResize();
                $("img[usemap='#"+$(v).attr('id')+"']").width("100%");
            });
        };
    });    
    </script>

<script>
	$(window).load(function() {
		AOS.init({
		    once: true
		});						
	});
</script>  

<script type="text/javascript" src="//wcs.naver.net/wcslog.js"></script>
<script type="text/javascript">
if(!wcs_add) var wcs_add = {};
wcs_add["wa"] = "12ea3d378e27970";
if(window.wcs) {
  wcs_do();
}
</script>

<script type="text/javascript" src="//wcs.naver.net/wcslog.js"></script>
<script type="text/javascript">
if(!wcs_add) var wcs_add = {};
wcs_add["wa"] = "72235324152f98";
if(window.wcs) {
  wcs_do();
}
</script>

<script type="text/javascript" src="//wcs.naver.net/wcslog.js"></script>
<script type="text/javascript">
if(!wcs_add) var wcs_add = {};
wcs_add["wa"] = "12ea9869bcc7520";
if(window.wcs) {
  wcs_do();
}
</script>

<script type="text/javascript" src="//wcs.naver.net/wcslog.js"></script>
<script type="text/javascript">
if(!wcs_add) var wcs_add = {};
wcs_add["wa"] = "135671bc7240cb0";
if(window.wcs) {
  wcs_do();
}
</script>

<script type="text/javascript" src="//wcs.naver.net/wcslog.js"></script>
<script type="text/javascript">
if(!wcs_add) var wcs_add = {};
wcs_add["wa"] = "bb8b3a71b2a02";
if(window.wcs) {
  wcs_do();
}
</script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-VFE4X0CXZB"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-VFE4X0CXZB');
</script>

<script type="text/javascript" charset="UTF-8" src="//t1.daumcdn.net/adfit/static/kp.js"></script>
<script type="text/javascript">
      kakaoPixel('3364891008157857273').pageView();
</script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17230359491"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-17230359491');
</script>





</head>