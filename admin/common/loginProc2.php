<?php
session_start();

// 관리자 계정 정보 (예시)
$admin_id = 'admin';
$admin_pw = 'master12!@'; // 실제로는 암호화된 값(DB에서 조회)으로 처리해야 안전합니다.

// 입력값 받기
$uid = isset($_POST['uid']) ? trim($_POST['uid']) : '';
$upw = isset($_POST['upw']) ? trim($_POST['upw']) : '';

// 유효성 검사
if ($uid === '' || $upw === '') {
    echo "<script>alert('아이디와 비밀번호를 모두 입력해주세요.'); history.back();</script>";
    exit;
}

// 로그인 체크 (실제로는 DB 조회로 대체해야 보안상 안전)
if ($uid === $admin_id && $upw === $admin_pw) {
    $_SESSION['admin_login'] = true;
    $_SESSION['admin_id'] = $uid;

    // 로그인 성공 → index로 이동
    header('Location: /admin/index.php');
    exit;
} else {
    echo "<script>alert('로그인 정보가 일치하지 않습니다.'); history.back();</script>";
    exit;
}