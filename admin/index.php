<?php
session_start();

// 로그인 세션이 없다면 로그인 폼으로 이동
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: /admin/common/loginFrm.php");
    exit;
}

// 로그인 되어 있으면 바로 /cs/list.php로 이동
header("Location: /admin/cs/list.php");
exit;