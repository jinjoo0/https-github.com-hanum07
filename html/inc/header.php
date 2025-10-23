<?
$phpself_s = explode("/",$_SERVER['PHP_SELF']);
$_cssFname = "";
if(isset($phpself_s[2])){
	$_cssFname = $phpself_s[2];
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
	<meta charset="UTF-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=Edge" />
	<meta name="viewport" content="viewport-fit=cover, width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no" />
	<meta name="format-detection" content="telephone=no" />
	<meta name="title" content="GRT">
	<meta name="subject" content="GRT">
	<meta name="copyright" content="카피라이터 입력">
	<meta name="description" content="설명문 입력">
	<meta name="keywords" content="키워드 입력">
	<meta name="author" content="만든사람 이름">
	<meta name="naver-site-verification" content=""> <!--네이버검색엔진용 : content 네이버등록시 발행되는 코드값등록-->
	<!--<meta name="robots" content="index,follow"> 기본값이 허용이랑 작성하지 않음-->
	<meta property="og:type" content="website">
	<meta property="og:title" content="사이트명 입력">
	<meta property="og:description" content="설명문 입력">
	<meta property="og:image" content="사이트 소개이미지"><!--예)카카오톡 링크 전달시 출력되는 이미지-->
	<meta property="og:url" content="사이트 url"><!--http://www.ulsanjm.co.kr/images/Share_img.png-->
	<title>GRT</title>
	<link rel="shortcut icon" href="../../favicon.ico">
	<link rel="canonical" href="사이트 주소"> <!--중복URL 제거 구문 -->
	<link rel="stylesheet" type="text/css" href="../../css/base.css" />
	<link rel="stylesheet" type="text/css" href="../../css/xeicon.min.css">
	<link rel="stylesheet" type="text/css" href="../../css/main.css">
	<link rel="stylesheet" type="text/css" href="../../css/nav.css">
	<link rel="stylesheet" type="text/css" href="../../css/swiper-bundle.css">
	<link rel="stylesheet" type="text/css" href="../../css/slick.css">
	<link rel="stylesheet" type="text/css" href="../../css/slick-theme.css">
	<link rel="stylesheet" type="text/css" href="../../css/bbs.css">
	<script type="text/javascript" src="../../js/jquery-2.2.4.min.js"></script>
	<script type="text/javascript" src="../../js/slick/slick.min.js"></script>
	<script type="text/javascript" src="../../js/fullpage.min.js"></script>
	<script type="text/javascript" src="../../js/swiper.min.js"></script>
	<script type="text/javascript" src="../../js/aos.js"></script>
	<script type="text/javascript" src="../../js/ui.js"></script>
	<script type="text/javascript" src="../../js/main.js"></script>
	<script type="text/javascript" src="../../js/common.js"></script>
	<!--[if lt IE 9]>
	<script src="/../../js/html5shiv.min.js"></script>
	<script src="/../../js/respond.min.js"></script>
	<![endif]-->
</head>
<body>
	<div id="wrap">
		<!-- header -->
	<!-- gnb:s -->
	<? include_once "nav.php"; ?>
	<!-- gnb:e -->