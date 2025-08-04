<?php
$uri = $_SERVER['REQUEST_URI'] ?? '';

if ($uri === '/robots.txt' || $uri === '/sitemap.xml') {
    // 정적 파일이므로 그대로 내려주기
    return false;
}

if ($uri === '/' || $uri === '/index.php') {
    // 루트 요청이므로 물리적인 index/index.php 파일을 직접 include (리디렉션 안 함)
    require __DIR__ . '/index/index.php';
    exit;
}

// 그 외 경로는 기존처럼 리디렉션 처리
header("HTTP/1.1 301 Moved Permanently");
header("Location: /index/index.php");
exit;