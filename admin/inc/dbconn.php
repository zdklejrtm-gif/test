<?php
// list.php 파일 최상단에 직접 DB 연결하기
$host = "localhost";
$user = "ssdb1";
$pass = "master12!@";
$dbname = "ssdb1_godohosting_com";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("DB 연결 실패: " . $conn->connect_error);
}
?>