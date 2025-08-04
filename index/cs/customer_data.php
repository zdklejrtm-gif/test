<?php
header('Content-Type: application/json; charset=utf-8');

// DB 접속 설정
$host = "localhost";
$user = "ssdb1";    
$password = "master12!@"; 
$dbname = "ssdb1_godohosting_com";      

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'DB 연결 실패: ' . $conn->connect_error]);
    exit;
}

// POST 데이터 받기
$name = isset($_POST['cname']) ? $conn->real_escape_string(trim($_POST['cname'])) : '';

// 휴대폰 번호 3부분 합치기
$p1 = isset($_POST['p1']) ? trim($_POST['p1']) : '';
$p2 = isset($_POST['p2']) ? trim($_POST['p2']) : '';
$p3 = isset($_POST['p3']) ? trim($_POST['p3']) : '';
$phone = '';
if ($p1 !== '' && $p2 !== '' && $p3 !== '') {
    $phone = $conn->real_escape_string($p1 . '-' . $p2 . '-' . $p3);
}

// 주소 셀렉트박스
$sido = isset($_POST['addr1']) ? $conn->real_escape_string(trim($_POST['addr1'])) : '';
$sgg = isset($_POST['addr2']) ? $conn->real_escape_string(trim($_POST['addr2'])) : '';
$emd = isset($_POST['addr3']) ? $conn->real_escape_string(trim($_POST['addr3'])) : '';

// 연령대와 성별 추가
$age = isset($_POST['age']) ? $conn->real_escape_string(trim($_POST['age'])) : '';
$sex = isset($_POST['sex']) ? $conn->real_escape_string(trim($_POST['sex'])) : '';

// 필수값 체크 (예: 이름과 전화번호)
if ($name === '' || $phone === '') {
    echo json_encode(['success' => false, 'message' => '이름과 전화번호는 필수 입력값입니다.']);
    exit;
}

// DB에 저장
$sql = "INSERT INTO submissions2 (name, phone, sido, sgg, emd, age, sex) 
        VALUES ('$name', '$phone', '$sido', '$sgg', '$emd', '$age', '$sex')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(['success' => true, 'message' => '등록이 완료되었습니다.']);
} else {
    echo json_encode(['success' => false, 'message' => '등록 중 오류가 발생했습니다']);
}

$conn->close();
?>
