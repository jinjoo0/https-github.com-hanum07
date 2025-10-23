
	<!--gnb:S-->
		<div class="navpc-box">
			<div class="navInner-pc">
				<h1 class="logo"><a href="../index.php"><span>허브엠텍</span></a></h1>
				<div class="navBox-pc">
					<div class="navMset">


						<!--nav : S-->
						<div class="navArea-pc">
							<nav id="navi-pc" class="mobile">
								<ul>
									<li>
										<a class="mdp01-pc" href="../lineup/infrastake.php">Line-Up</a>
										<div class="subnavi-pc">
											<ul>
												<li><a href="../lineup/infrastake.php"><span>infra Stake</span></a></li>
												<li><a href="../lineup/nano.php"><span>nano Stake</span></a></li>
												<li><a href="../lineup/infraweld.php"><span>infraWeld</span></a></li>
												<li><a href="../lineup/hotairstake.php"><span>Hot-Air STAKE</span></a></li>
											</ul>
										</div>
									</li>
									<li>
										<a class="mdp01-pc" href="../products/powermodule.php">Other Products</a>
										<div class="subnavi-pc">
											<ul>
												<li><a href="../products/powermodule.php"><span>Power Module</span></a></li>
												<li><a href="../products/portableinfra.php"><span>Portable Infra Stake</span></a></li>
												<li><a onClick="alert('준비중입니다.')" href="#this"><span>System Module</span></a></li>
											</ul>
										</div>
									</li>
									<li>
										<a class="mdp01-pc" href="../support/spare.php">Support</a>
										<div class="subnavi-pc">
											<ul>
												<li><a href="../support/spare.php"><span>Spare Parts</span></a></li>
												<li><a href="../support/guide.php"><span>Guide</span></a></li>
												<li><a href="#this" onClick="alert('준비중입니다.')"><span>3D Date</span></a></li>
												<!-- <li><a href="../support/3d.php"><span>3D Date</span></a></li> -->
											</ul>
										</div>
									</li>
									<li>
										<a class="mdp01-pc" href="../company/about.php">Company</a>
										<div class="subnavi-pc">
											<ul>
												<li><a href="../company/about.php"><span>About HMT</span></a></li>
												<li><a href="#this" onClick="alert('준비중입니다.')"><span>Histroy</span></a></li>
												<li><a href="#this" onClick="alert('준비중입니다.')"><span>Vision</span></a></li>
												<li><a href="#this" onClick="alert('준비중입니다.')"><span>Certification</span></a></li>
												<li><a href="#this" onClick="alert('준비중입니다.')"><span>Location</span></a></li>
											</ul>
										</div>
									</li>
								</ul>
							</nav>
						</div>
						<!--nav : E-->
					</div>
				</div>

			</div>
		</div>	<!--gnb:E-->


<script>
/* 기준 화면 값 */
var flag_width = 1200;
var flag = false;

function getWidth() {
	return window.innerWidth;
}

/* 페이지 로드 완료 */
document.addEventListener('DOMContentLoaded', () => {
	$("#navi-pc > ul > li").removeClass('on');
	$('.bgLayer').click(() => {
		//hideMenu();
	});
	if (getWidth() > flag_width) menuControll(getWidth());
});

/* Menu Controll */
function menuControll(val) {
	if (val > flag_width) {
		pcMenu();
		flag = true;
	} else {
		mobileMenu();
		flag = false;
	}
}

/* PC Menu */
function pcMenu() {
	$(".navBox-pc").off("mouseenter focus").on("mouseenter focus", (e) => {
		if (!flag) return;

		if ($('.bgLayer').is(":hidden")) {
			$('.subnavi-pc').stop().show();
			$(e.currentTarget).closest('div.navInner-pc').addClass('on');
		}
	});
	if (!$('.bgLayer').is(':visible')) {
		$("#navi-pc > ul > li").off('mouseenter focus').on('mouseenter focus', (e) => {
			if (!flag) return;

			$(e.currentTarget).parent().children().siblings('li').removeClass('on');
			$(e.currentTarget).addClass('on');
		});
	}
	$(".navInner-pc").off('mouseleave').on('mouseleave', () => {
		if (!flag) return;

		$(".navBox-pc").parent().removeClass('on');
		$('.subnavi-pc').stop().hide();
		if (!$('.bgLayer').is(':visible'))
			$("#navi-pc > ul > li").removeClass('on');
	});
}


</script>