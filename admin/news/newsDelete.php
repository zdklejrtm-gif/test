<?php
include $_SERVER['DOCUMENT_ROOT'].'/admin/inc/dbconn.php';

$ids = $_POST['ids'] ?? [];

if (count($ids) > 0) {
    $idList = implode(",", array_map('intval', $ids)); // SQL 인젝션 방지
    $sql = "DELETE FROM TBL_NEWS WHERE NIDX IN ($idList)";
    $result = $conn->query($sql);
    echo $result ? "success" : "fail";
} else {
    echo "no_ids";
}
?>