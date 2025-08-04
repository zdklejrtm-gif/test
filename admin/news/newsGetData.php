<?php
include $_SERVER['DOCUMENT_ROOT'].'/admin/inc/dbconn.php';

$nidx = intval($_POST['nidx']); // 보안상 정수로 변환
$sql = "SELECT * FROM TBL_NEWS WHERE NIDX = $nidx";
$result = $conn->query($sql);

if ($row = $result->fetch_assoc()) {
    echo json_encode($row);
} else {
    echo json_encode(null);
}
?>
