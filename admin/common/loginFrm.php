<? include $_SERVER["DOCUMENT_ROOT"].'/admin/inc/_head.php'; ?>
<body>

<link rel="stylesheet" type="text/css" href="/admin/css/login.css?v=<?=genTimeStamp()?>" />
<main>
    <div class="wrapper fadeInDown">
        <div id="formContent">
            <!-- Icon -->
            <div class="fadeIn first title">
                <p class="name"><?=$SiteName?></p>
				<p class="name">관리자페이지</p>
            </div>

            <!-- Login Form -->
            <form id="frm-login" action="loginProc2.php" method="post">
				
                <input type="text" id="" class="fadeIn second" name="uid" placeholder="아이디 를 입력해주세요.">
                <input type="password" id="" class="fadeIn third" name="upw" placeholder="패스워드 를 입력해주세요.">
                <input type="submit" class="fadeIn fourth" value="Log In">
            </form>

        </div>
    </div>
</main>
    
</body>


</html>