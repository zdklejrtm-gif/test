<?php
include $_SERVER['DOCUMENT_ROOT'].'/admin/inc/dbconn.php';

$sitecd = $_POST['sitecd'] ?? '';
$nmedia = $_POST['nmedia'] ?? '';
$ntitle = $_POST['ntitle'] ?? '';
$ncontent = $_POST['ncontent'] ?? '';
$nurl = $_POST['nurl'] ?? '';

$sql = "INSERT INTO TBL_NEWS (SITECD, NMEDIA, NTITLE, NCONTENT, NURL) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $sitecd, $nmedia, $ntitle, $ncontent, $nurl);
$result = $stmt->execute();

if ($result) {
    echo 1;  // 성공하면 1 출력
} else {
    echo 0;  // 실패하면 0 출력
}
?>