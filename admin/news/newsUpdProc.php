<?php
include $_SERVER['DOCUMENT_ROOT'].'/admin/inc/dbconn.php';

$nidx = $_POST['nidx'];
$sitecd = $_POST['sitecd'];
$nmedia = $_POST['nmedia'];
$ntitle = $_POST['ntitle'];
$ncontent = $_POST['ncontent'] ?? '';
$nurl = $_POST['nurl'] ?? null;

$sql = "UPDATE TBL_NEWS 
        SET SITECD = ?, NMEDIA = ?, NTITLE = ?, NCONTENT = ?, NURL = ?
        WHERE NIDX = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssi", $sitecd, $nmedia, $ntitle, $ncontent, $nurl, $nidx);
$result = $stmt->execute();

if ($result) {
    echo "<script>alert('수정 완료'); location.href='list.php';</script>";
} else {
    echo "<script>alert('수정 실패'); history.back();</script>";
}
?>