<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/include_utf8.php");
session_start();
chkLogin(); // 로그인 확인 함수

$host = "localhost";
$user = "ssdb1";
$password = "master12!@";
$database = "ssdb1_godohosting_com";

// DB 연결
$conn = new mysqli($host, $user, $password, $database);
$conn->set_charset("utf8");

// POST 데이터 확인
if (!isset($_POST['appids']) || empty(trim($_POST['appids']))) {
    echo 0;
    exit;
}

// appids 문자열 → 배열
$appids = trim($_POST['appids']);
$idArray = array_map('intval', explode(",", $appids)); // 정수 배열화

// SQL 준비
$placeholders = implode(',', array_fill(0, count($idArray), '?'));
$sql = "DELETE FROM submissions2 WHERE id IN ($placeholders)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo "Error: " . $conn->error;
    exit;
}

// 바인딩
$types = str_repeat('i', count($idArray)); // 모두 정수형
$stmt->bind_param($types, ...$idArray);

// 실행
if ($stmt->execute()) {
    echo 1;
} else {
    echo 0;
}

// 마무리
$stmt->close();
$conn->close();
?>