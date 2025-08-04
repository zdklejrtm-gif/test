/* pc mobile ���� */
$(document).ready(function () {

    $( window ).resize(function() {
        var width=window.innerWidth;
        if (width < 1081){
            $(".PC_POP").addClass("disN2");
        }else{
            $(".PC_POP").removeClass("disN2");
            $(".MB_POP").addClass("disN2");
        }
            }).resize();
    
        var position = $("header").offset().top;
        $(window).scroll(function (e) {
            var scroll = $(window).scrollTop();
            if (scroll > position) {
                $("header").addClass("SlideF");
            } else {
                $("header").removeClass("SlideF");
            }
        });

        Splitting();

		history.scrollRestoration = "manual"

});

/*topPop*/
$(".topPOP .con").click(function() {
	$(".layer_popup").fadeIn();
	$(".popup_wrap3").fadeIn();
});


/*tabmenu*/
$("#tabs01").tabs({
    show: {
        effect: "fade",
        duration: 500
    }
});
$(document).ready(function () {
    $(".tabmenu > li").each(function () {
        $(this).click(function () {
            $(this).addClass("active");
            $(this).siblings().removeClass("active");
        });
    });
});


$(document).ready(function () {
    var cate1 = ["intro"];
    var cate2 = ["location"];
    var cate3 = ["premium"];
    var cate4 = ["point"];
    var cate5 = ["contact"];
    var cate6 = ["cs"];
	var cate7 = ["space"];


    var url = window.location.href;

    var ar = url.split("/");
    var id = ar[ar.length - 2];


    if (cate1.indexOf(id) > -1) {
        $("#cate1").addClass("on");
    } else if (cate2.indexOf(id) > -1) {
        $("#cate2").addClass("on");
    } else if (cate3.indexOf(id) > -1) {
        $("#cate3").addClass("on");
    } else if (cate4.indexOf(id) > -1) {
        $("#cate4").addClass("on");
    } else if (cate5.indexOf(id) > -1) {
        $("#cate5").addClass("on");
    } else if (cate6.indexOf(id) > -1) {
        $("#cate6").addClass("on");
    } else if (cate7.indexOf(id) > -1) {
        $("#cate7").addClass("on");
    }
});


/*go top*/
$(window).scroll(function () {
    npos = $(window).scrollTop();
    commonTop.scrollCheck();
}); //end scroll
var commonTop = {
    flag: true,
    btnTopFlag: false,
    scrollCheck: function () {
        var _topY = 135;
        if (npos >= _topY) {
            if (!commonTop.btnTopFlag) {
                $('#top_scroll').stop(true).fadeIn(300);
            }
            commonTop.btnTopFlag = true;
        } else {
            if (commonTop.btnTopFlag) {
                $('#top_scroll').stop(true).fadeOut(300);
            }
            commonTop.btnTopFlag = false;
        }
    },
}

function set_ui() {
    var UserAgent = navigator.userAgent;
    var UserFlag = true;
    if (UserAgent.match(/iPhone|iPad|iPod|Android|Windows CE|BlackBerry|Symbian|Windows Phone|webOS|Opera Mini|Opera Mobi|POLARIS|IEMobile|lgtelecom|nokia|SonyEricsson/i) != null || UserAgent.match(/LG|SAMSUNG|Samsung/) != null) {
        UserFlag = false;
    }
    return UserFlag
}; //end set_ui
function gotop() {
    $('html,body').stop().animate({
        scrollTop: 0
    }, 650)
}





$(function () {
    var defaultTop = parseInt($(".right_side").css("top"));
    $(window).on("scroll", function () {
        var scv = $(window).scrollTop();
        var wHeight = $(document).height();
        var cHeight = $(".section").height();
        if (scv < 600) {
            $(".right_side").stop().animate({
                top: defaultTop + "px"
            }, 800);
        } else if (scv >= 600 && scv <= cHeight + 5000) {
            $(".right_side").stop().animate({
                top: scv + 130 + "px"
            }, 800);
        } else {
            $(".right_side").stop().animate({
                top: cHeight + 130 + "px"
            }, 800);
        }

    });
});



$(document).ready(function () {
    $("li.menu_head").click(function () {
        $(this).css({
            backgroundImage: "url()"
        }).next("div.menu_body").slideDown(300).siblings("div.menu_body").slideUp("slow");
    });
});

$('.btn_mobileMenu').click(function () {
    if ($('.mobileMenu').is(':hidden')) {
        $('.mobileMenu').show();
        $('.btn_mobileMenu').hide();
    } else {
        $('.mobileMenu').hide(150);
    }
    return false;
});
$('.close').click(function () {
    $('.mobileMenu').hide(150);
    $('.btn_mobileMenu').show();
});
$('.underlayer').click(function () {
    $('.mobileMenu').hide(150);
    $('.btn_mobileMenu').show();
});
$(document).click(function () {
    $('.mobileMenu').hide(150);
});
$('.mobileMenu').click(function (e) {
    e.stopPropagation();
});


