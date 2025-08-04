<? require_once($_SERVER["DOCUMENT_ROOT"]."/include_utf8.php"); ?>
<?
error_reporting(E_ALL);
ini_set('display_errors','1');


include_once(G5_LIB_PATH.'/visit.lib.php');

$fr_date = isset($_REQUEST['sdate']) ? preg_replace('/[^0-9 :\-]/i', '', $_REQUEST['sdate']) : G5_TIME_YMD;
$to_date = isset($_REQUEST['edate']) ? preg_replace('/[^0-9 :\-]/i', '', $_REQUEST['edate']) : G5_TIME_YMD;

$g5['title'] = '일별 접속자집계';


$colspan = 4;

$max = 0;
$sum_count = 0;
$arr = array();

$sql = " select * from {$g5['visit_table']}
          where vi_date between '$fr_date' and '$to_date' ";
$result = sql_query($sql);
while ($row=sql_fetch_array($result)) {
    $s = $row['vi_device'];
    if(!$s)
        $s = '기타';

    if( isset($arr[$s]) ){
        $arr[$s]++;
    } else {
        $arr[$s] = 1;
    }

    if ($arr[$s] > $max) $max = $arr[$s];

    $sum_count++;
}
?>

<div class="scroll">
	<table>
		<colgroup>
			<col style="width:15%">
			<col style="width:auto;">
			<col style="width:15%">
			<col style="width:15%">
		</colgroup>
		<thead>
			<tr>
				<th class="border">접속기기</th>
				<th class="border">그래프</th>
				<th class="border">접속자수</th>
				<th class="border">비율(%)</th>
			</tr>
		</thead>
		<tbody id="stats-list">
		<?php
			$i = 0;
			$k = 0;
			$save_count = -1;
			$tot_count = 0;
			if (count($arr)) {
				arsort($arr);
				foreach ($arr as $key=>$value) {
					$count = $arr[$key];
					if ($save_count != $count) {
						$i++;
						$no = $i;
						$save_count = $count;
					} else {
						$no = '';
					}

					if (!$key) {
						$key = '기타';
					}

					$rate = ($count / $sum_count * 100);
					$s_rate = number_format($rate, 1);

					$bg = 'bg'.($i%2);
			?>

			<tr class="con_list">
				<td class="border bg " data-date="<?php echo $key ?>"><div class=""><?php echo $key ?></div></td>
				<td class="border">
					<div class="guageWrap">
						<div class="guage" style="width:<?php echo $s_rate ?>%;"></div>
					</div>
				</td>
				<td class="border"><?php echo $count ?></td>
				<td class="border"><?php echo $s_rate ?></td>
			</tr>
		 <?php
			$i++;
			}
		} else {
			echo '<tr><td colspan="'.$colspan.'" class="empty_table">자료가 없습니다.</td></tr>';
		}
		?>
			
			<tr class="con_list active">
				<td class="border bg" colspan="2">TOTAL VISIT</td>
				<td class="border bg--result" ><?=$sum_count?></td>
				<td class="border bg--result">100%</td>
			</tr>
		</tbody>
	</table>
</div>