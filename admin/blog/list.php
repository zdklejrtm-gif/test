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
                    <h2 class="">모델하우스 소식</h2>
                    
                </div>
                <div class="content">
				<!-- <iframe src="http://hillstate-thesharp-sangsaengpark.co.kr/g5/bbs/board.php?bo_table=blog" width="100%"></iframe> -->
				<iframe src="http://hillstate-thesharp-sangsaengpark.co.kr/bbs/board.php?bo_table=blog" width="100%" height="600px" style="border:none;"></iframe>
				
                    
                </div>
                <!-- The Modal -->

           </div>
        </div>


    </section>
</main>



    
</body>
</html>






