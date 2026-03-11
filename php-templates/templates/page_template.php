<?
if (stripos($_SERVER['REQUEST_URI'], 'php-templates')) {
	header('Location: https://google.com');
}
?>
<!-- Do not edit -->
<!doctype html>
<html>
<? include_once('php-templates/head.php') ?>
<body>
<? include_once('php-templates/header.php') ?>
<main>
	<article class="wrapper">
		<? include_once('php-templates/advantages.php') ?>
		<section>

		</section>
	</article>
</main>
<? include_once('php-templates/footer.php') ?>
</body>
</html>
<!-- Do not edit -->


<section>
	<div class="longread" id="text_for_bottom">
	</div>
	<div class="gradient_for_bottom_text" id="gradient_for_bottom"></div>
	<div id="readmore">Читать далее</div>
</section>

<div class="page_card_delivery">
	<a href="/dostavka-pechatej" class="no_decor">
		<section class="page_card shadow_box">
			<h3>Доставка</h3>
			<div>
				<div class="page_card_img_wrapper"><img src="/media/img/index_page_cards/dostavka.png"
				                                        alt=""></div>
				<div>
					<p>Доставка от 1 часа! Доставка печатей и штампов осуществляется ежедневно, без праздников и выходных. Доставка за МКАД и по России рассчитывается индивидуально. Самовывоз доступен из двух офисов компании.</p>
					<p class="price_text"><b>От 200р.</b></p>
				</div>
			</div>
		</section>
	</a>
</div>
