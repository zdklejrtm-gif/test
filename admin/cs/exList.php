<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/include_utf8.php");
session_start();
chkLogin();

$host = "localhost";
$user = "ssdb1";
$password = "master12!@";
$database = "ssdb1_godohosting_com";

$conn = new mysqli($host, $user, $password, $database);
$conn->set_charset("utf8");

// 데이터 가져오기 (sex, age 추가)
$sql = "SELECT id, name, phone, sido, sgg, emd, sex, age, reg_Date FROM submissions2 ORDER BY id DESC";
$result = $conn->query($sql);

// 헤더 설정 (Excel 다운로드)
header("Content-type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=관심고객리스트.xls");
header("Content-Description: PHP4 Generated Data");
?>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<table border="1" cellpadding="0" cellspacing="0">
    <colgroup>
        <col width="5%">
        <col width="15%">
        <col width="15%">
        <col width="30%">
        <col width="10%">
        <col width="10%">
        <col width="15%">
    </colgroup>
    <thead>
        <tr>
            <th>No</th>
            <th>이름</th>
            <th>휴대폰</th>
            <th>주소</th>
            <th>연령대</th>
            <th>성별</th>
            <th>등록일</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $num = $result->num_rows;
        if ($result && $num > 0) {
            while ($row = $result->fetch_assoc()) {
                $addr = $row['sido'] . ' ' . $row['sgg'] . ' ' . $row['emd'];
                // 성별 표시 예시: 'M' → '남', 'F' → '여', 기타 공백 처리
                $sexDisplay = '';
                if ($row['sex'] === 'M' || strtolower($row['sex']) === '남') {
                    $sexDisplay = '남';
                } elseif ($row['sex'] === 'F' || strtolower($row['sex']) === '여') {
                    $sexDisplay = '여';
                } else {
                    $sexDisplay = htmlspecialchars($row['sex']);
                }
                $ageDisplay = htmlspecialchars($row['age']);
                ?>
                <tr>
                    <td><?= $num ?></td>
                    <td><?= htmlspecialchars($row["name"]) ?></td>
                    <td><?= htmlspecialchars($row["phone"]) ?></td>
                    <td><?= htmlspecialchars($addr) ?></td>
                    <td><?= $ageDisplay ?></td>
                    <td><?= $sexDisplay ?></td>
                    <td><?= date('Y-m-d', strtotime($row["reg_Date"])) ?></td>
                </tr>
                <?php
                $num--;
            }
        }
        ?>
    </tbody>
</table>
