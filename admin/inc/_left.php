

<div class="sidemenu">
	<nav>
		<ul>
			
			
			<!-- <li class="menu lnb-menu lnb-news "><a href="/admin/news/list.php"><i class="fas fa-list"></i>언론홍보</a></li> -->
			<li class="menu lnb-menu lnb-news "><a href="/admin/cs/list.php"><i class="fas fa-list"></i>관심고객</a></li>
		
		</ul>
	</nav>
	<div class="btn_size"><i class="fas fa-angle-double-left"></i></div>
	<footer class="footer">COPYRIGHT ⓒ <?=$SiteName?>. ALL RIGHTS RESERVED.</footer>
</div>

<script type="text/javascript">
$(document).ready(function () {
	$(".sidemenu .menu").click(function(){

		$(this).siblings().removeClass("active");
		$(this).toggleClass("active");
	});

	$(".btn_size").click(function(){
		$(".sidemenu").toggleClass("sideHide");
	});

});
</script>