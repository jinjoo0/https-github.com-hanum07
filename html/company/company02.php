 
		<? include_once "../inc/header.php"; ?> 

 
		<section class="sub_top">
			<div class="sub_page_info inner">
				<div class="left_area">
					<h2 class="sub_title">회사소개</h2>
					<div class="sub_nav">
						<a href="./company01.php">CEO 메시지</a>
						<a class="active" href="#">주요연혁</a>
						<a href="./company03.php">오시는길</a>
					</div>
				</div>
				<div class="breadcrumb"> 
					<ul>
						<li><a href="../main/index.php"><img src="../../images/sub/ico_home.png" alt="HOME"></a></li>
						<li>회사소개</li>
						<li>주요연혁</li>
					</ul>
				</div>
			</div>
			<div class="sub_visual bg_0201 animate">&nbsp;</div>
		</section> 
 
		<section class="sub_cont">
			<div class="inner" data-aos="fade-up"> 
				<div class="history_bg">
					<div class="history_bginner">
						<p>설립 - 2025</p>
						<span>자원의 미래설계</span>
					</div>
				</div> 
				<div class="historybox">
					<div class="history_info">
						<div class="info">
							<p class="tit">자원의 미래를 설계하며 지속가능한 순환경제<br><span>GRT</span>가 만들어갑니다.</p>
							<p class="txt firsttxt">㈜지알티는 2022년 창립 이래, 중고장비 해체·분해 분야의 전문성을 기반으로 자원 순환과 탄소저감에 기여하는 친환경 기술 기업으로 성장해왔습니다.</p>
							<p class="txt">단순 재활용을 넘어 정밀 분해, 자원 회수, 고부가가치 창출까지 실현하며, 폐기물 처리 산업의 패러다임 전환을 선도하고 있습니다.</p>
							<p class="txt">또한, 예비 사회적기업으로서 지역사회 공헌과 포용적 일자리 창출을 통해 지속가능한 미래와 함께 성장하는 환경 솔루션 파트너로 나아가고 있습니다.</p>
						</div>
					</div>
					<div class="history-body" id="his-list">
						<div class="bar-box">
							<span class="bar" id="red-line" style="height: 0px;"></span>
						</div>
						<div class="year-cont-wrap">
							<article class="year-cont">
								<div class="year-txt-wrap">
									<p class="year-cont-tt">2025</p>
									<ul class="year-cont-date">
										<li class="year-cont-list"> 
											<p class="text">소상공인 아이콘육성사업</p>
										</li>
										<li class="year-cont-list"> 
											<p class="text">경북 테크노파크 청년 CEO 육성사업</p>
										</li> 
									</ul>
								</div>
							</article>
							<article class="year-cont">
								<div class="year-txt-wrap">
									<p class="year-cont-tt">2024</p>
									<ul class="year-cont-date">
										<li class="year-cont-list"> 
											<p class="text">경북형 사회적경제 창업학교 우수 기업 선정</p>
										</li>
										<li class="year-cont-list"> 
											<p class="text">경북청년창업사관학교 입교(평가결과 : 우수기업)</p>
										</li> 
									</ul>
								</div>
							</article>
							<article class="year-cont">
								<div class="year-txt-wrap">
									<p class="year-cont-tt">2023</p>
									<ul class="year-cont-date">
										<li class="year-cont-list"> 
											<p class="text">㈜지알티 지역형 예비사회적기업 지정</p>
										</li>
										<li class="year-cont-list"> 
											<p class="text">㈜지알티 법인사업자 전환</p>
										</li>
										<li class="year-cont-list"> 
											<p class="text">대구대학교 산학협력단 사회적기업가 육성사업</p>
										</li> 
									</ul>
								</div>
							</article>
							<article class="year-cont">
								<div class="year-txt-wrap">
									<p class="year-cont-tt">2022</p>
									<ul class="year-cont-date">
										<li class="year-cont-list"> 
											<p class="text">(사)지역과쇼셜비즈턴-키형 청년창업사업</p>
										</li> 
									</ul>
								</div>
							</article>
						</div>
					</div> 
				</div> 
			</div>
		</div>

<script>
$(document).ready(function () {
  var $info = $('.history_info .info');
  var $historyBody = $('.history-body');
  var $bar = $(".bar-box .bar");
  var $historyBg = $(".history_bg");

  var historyTop = 0;
  var historyHeight = 0;
  var bodyTop = 0;
  var bodyHeight = 0;
  var bodyBottom = 0;

  function updatePositions() {
    if ($historyBg.length && $historyBody.length) {
      historyTop = $historyBg.offset().top;
      historyHeight = $historyBody.outerHeight();

      bodyTop = $historyBody.offset().top;
      bodyHeight = $historyBody.outerHeight();
      bodyBottom = bodyTop + bodyHeight;
    }
  }

  // 초기 위치 값 설정
  updatePositions();

  // 윈도우 리사이즈 시에도 위치 값 재계산
  $(window).on("resize", function () {
    updatePositions();
  });

  $(window).on("scroll", function () {
    var scrollTop = $(window).scrollTop();
    var windowHeight = $(window).height();
    var scrollMid = scrollTop + windowHeight / 2;

    // progress 계산 및 bar 높이 조절
    var progress = (scrollMid - historyTop) / historyHeight;
    progress = Math.max(0, Math.min(1, progress));
    var barHeight = progress * historyHeight;
    $bar.css("height", barHeight + "px");

    // .info active 클래스 토글
    if (scrollMid >= bodyTop && scrollMid <= bodyBottom) {
      $info.addClass('active');
    } else {
      $info.removeClass('active');
    }
  });
});
</script>
		<!-- footer -->
		<? include_once "../inc/footer.php"; ?>
		<!-- //footer -->
	</div>
</body>
</html>



