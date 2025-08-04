<div class="popup_wrap2 PC_POP v1 dragpop" id="popup8" data-aos="fade-down" data-aos-anchor-placement="top-center" data-aos-duration="1000" data-aos-offset="-500" data-aos-delay="5000" style="transition-delay: 12s;left:30%;">
		<ul>
			<li>
				<img src="/index/images/popup_visit.jpg?v=<?=genTimeStamp()?>" alt="" usemap="" >
			</li> 
			<li>
				<a href="/index/cs/customer.php">
					<img src="/index/images/popup_customer.jpg?v=<?=genTimeStamp()?>" alt="" usemap="" >
				</a>
			</li> 
		</ul>
		<div class="bt">
			<span id="check"><input type="checkbox" value="checkbox" name="chkbox" id="chkday8" /><label for="chkday8">오늘 하루 열지 않기</label></span>
			<a id="close8" class="btn-close">닫기 <span>×</span></a>
		</div>
	</div>
	
<div id="popup10" class="MB_POP" data-aos="fade-down" data-aos-anchor-placement="top-center" data-aos-duration="1000" data-aos-offset="-500" data-aos-delay="" style="transition-delay: 6s;">
	
		<div class="fade">
			
			<div>
				<img src="/index/images/popup_visit.jpg?v=<?=genTimeStamp()?>" alt="" usemap="" >
			</div>
			<div>
				<a href="/index/cs/customer.php">
					<img src="/index/images/popup_customer.jpg?v=<?=genTimeStamp()?>" alt="" usemap="" >
				</a>
			</div>
	
	
	    </div>
		<div class="bt">
			<span id="check"><input type="checkbox" value="checkbox" name="chkbox" id="chkday10" /><label for="chkday10">오늘 하루 열지 않기</label></span>
			<a id="close10" class="btn-close">팝업 닫기 <span>×</span></a>
		</div>
	</div> 

<script language="Javascript" type="text/javascript">
        function getCookie(cname) {
            var name = cname + "=";
            var ca = document.cookie.split(';');
            for (var i = 0; i < ca.length; i++) {
                var c = ca[i];
                while (c.charAt(0) == ' ') c = c.substring(1);
                if (c.indexOf(name) != -1) return c.substring(name.length, c.length);
            }
            return "";
        }

        function setCookie(cname, cvalue, exdays) {
            var d = new Date();
            d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
            var expires = "expires=" + d.toUTCString();
            document.cookie = cname + "=" + cvalue + "; " + expires;
        }

    </script>


    <script>
        $('.fade').slick({
            autoplay: false,
            dots: false,
            infinite: true,
            speed: 500,
            fade: true,
            arrows: true,
            cssEase: 'linear'
        });

    </script>

<script>
    function couponClose8() {
        if ($("input[name='chkbox']").is(":checked") == true) {
            setCookie("close8", "Y", 1);
        }
        $("#popup8").hide();
    }
    $(document).ready(function() {
        cookiedata = document.cookie;
        if (cookiedata.indexOf("close8=Y") < 0) {
            $("#popup8").show();
        } else {
            $("#popup8").addClass('disN2');
        }
        $("#close8").click(function() {
            couponClose8();
        });
    });
</script>

<script>
    function couponClose9() {
        if ($("input[name='chkbox']").is(":checked") == true) {
            setCookie("close9", "Y", 1);
        }
        $("#popup9").hide();
    }
    $(document).ready(function() {
        cookiedata = document.cookie;
        if (cookiedata.indexOf("close9=Y") < 0) {
            $("#popup9").show();
        } else {
            $("#popup9").addClass('disN2');
        }
        $("#close9").click(function() {
            couponClose9();
        });
    });
</script>


<script>
    function couponClose10() {
        if ($("input[name='chkbox']").is(":checked") == true) {
            setCookie("close10", "Y", 1);
        }
        $("#popup10").hide();
    }
    $(document).ready(function() {
        cookiedata = document.cookie;
        if (cookiedata.indexOf("close10=Y") < 0) {
            $("#popup10").show();
        } else {
            $("#popup10").hide();
        }
        $("#close10").click(function() {
            couponClose10();
        });
    });
</script>