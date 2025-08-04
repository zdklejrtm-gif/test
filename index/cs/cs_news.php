<?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_head.php'; ?>

<?php
// DB 연결
$host = 'localhost';
$dbname = 'ossk1_godohosting_com';
$user = 'ossk1';
$pass = 'dhtksdptmzpdl1!';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("DB 연결 실패: " . $e->getMessage());
}

// 페이징 처리
$l_page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$listSize = 6;
$pagingSize = 5; // ← 이 부분 중요!
$offset = ($l_page - 1) * $listSize;

$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM TBL_NEWS");
$total = $stmt->fetch()['cnt'];
$l_last = ceil($total / $listSize);

// 리스트 조회
$stmt = $pdo->prepare("SELECT NIDX, NMEDIA, NTITLE, NCONTENT, NURL, DATE_FORMAT(REGDATE, '%Y-%m-%d') as rdate 
                       FROM TBL_NEWS 
                       ORDER BY REGDATE DESC 
                       LIMIT :offset, :listSize");
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':listSize', $listSize, PDO::PARAM_INT);
$stmt->execute();
$l_dataset = $stmt->fetchAll();
?>


<body class="">


    <?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_header.php'; ?>


    <div class="subWrap">

      <?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_quick.php'; ?>

      <?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_subVisual.php'; ?>
      <div class="titleArea">
        <div class="titleArea_bg"></div>
        <h3 class="sub">오랜 기다림의 완성, 더 큰 중심생활의 시작!</h3>
        <h2 class="main">언론보도</h2>
      </div>

      <div class="container">
        <div class="inner wow fadeIn" data-wow-delay="800ms" data-wow-duration="1s">
          <div class="news_list_new">
            <ul class="list_wrap">
              <?php if ($l_dataset): ?>
              <?php foreach ($l_dataset as $row): ?>
              <li class="list">
                <a class="link" href="<?= htmlspecialchars($row["NURL"]) ?>" target="_blank">
                  <div class="top">
                    <p class="media"><?= htmlspecialchars($row["NMEDIA"]) ?></p>
                    <p class="title"><?= htmlspecialchars($row["NTITLE"]) ?></p>
                  </div>
                  <div class="bottom">
                    <p class="explain"><?= htmlspecialchars($row["NCONTENT"]) ?></p>
                  </div>
                </a>
              </li>
              <?php endforeach; ?>
              <?php else: ?>
              <li class="list">언론보도 내역이 없습니다.</li>
              <?php endif; ?>
            </ul>
          </div>

          <!-- <div class="paging">
            <ul>
              <?php
                for ($i = 1; $i <= $l_last; $i++) {
                    $class = ($i == $l_page) ? 'style="font-weight:bold;"' : '';
                    echo "<li><a href='?page={$i}' {$class}>{$i}</a></li>";
                }
                ?>
            </ul>
          </div> -->
			<div class="paging">
				<?php PrintPagingList($l_page, $l_last, $pagingSize); ?>
			</div>	
        </div>
      </div>
    </div>

<?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_footer.php'; ?>

<script type="text/javascript" src="/index/js/jquery.nice-select.js"></script>
<script type="text/javascript" src="/index/js/common.js"></script>
<script type="text/javascript" src="/index/js/ui.js"></script>

<script>
function goList(page) {
    location.href = "?page=" + page;
}
</script>

</body>
</html>
