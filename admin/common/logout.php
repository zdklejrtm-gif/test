<?php
session_start();

// 모든 세션 변수 해제
$_SESSION = array();

// 세션 쿠키도 삭제 (있을 경우)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 세션 자체 제거
session_destroy();

// 로그인 페이지 또는 메인 페이지로 이동
header("Location: /admin/common/loginFrm.php");
exit;