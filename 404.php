<?
$title = '404. Страница не найдена';
?>
<!doctype html>
<html>
<? include_once('php-templates/head.php') ?>
<body>
<? include_once('php-templates/header.php') ?>
<!-- 404 page, edited from sftp -->
<main>
	<article class="wrapper">
		<section id="page404">
			<h1>Извините, страница не найдена :(</h1>
			<p>
				Попробуйте <a href="javascript:history.go(-1)">вернуться назад</a>, или на <a href="https://xn-----6kcbbzq4dzae7cg4d.xn--p1ai/">главную страницу</a>.<br>
			</p>
		</section>
		<div class="page_card_index">
			<a href="/pechati/" class="no_decor">
				<section class="page_card shadow_box">
					<h3>Печати</h3>
					<div>
						<div class="page_card_img_wrapper"><img src="/media/img/index_page_cards/izgotovlenie_pechatej.jpg" alt=""></div>
						<p>Мы изготавливаем различные печати для ИП, ООО, ЗАО, врачей и др. Минимальное время изготовления - 30 минут. </p>
					</div>
				</section>
			</a>
			<a href="/stamp/" class="no_decor">
				<section class="page_card shadow_box">
					<h3>Штампы</h3>
					<div><div class="page_card_img_wrapper"><img src="/media/img/index_page_cards/izgotovlenie_shtampov.jpg" alt=""></div>
						<p>Мы можем изготовить штамп по Вашему макету, либо Вы можете выбрать макет из имеющихся у нас образцов.</p>
					</div>
				</section>
			</a>
			<a href="/izgotovlenie-faksimile" class="no_decor">
				<section class="page_card shadow_box">
					<h3>Факсимиле</h3>
					<div><div class="page_card_img_wrapper"><img src="/media/img/index_page_cards/izgotovlenie_faksimile.jpg" alt=""></div>
						<p>Для изготовления факсимиле необходима подпись. Мы сделаем штамп, оттиски с которого будут идентичны подписи.</p>
					</div>
				</section>
			</a>
		</div>
		<div class="page_card_delivery">
			<a href="/dostavka-pechatej" class="no_decor">
				<section class="page_card shadow_box">
					<h3>Доставка</h3>
					<div>
						<div class="page_card_img_wrapper"><img src="/media/img/index_page_cards/dostavka.png" alt=""></div>
						<div>
							<p>Доставка от 1 часа! Доставка печатей и штампов осуществляется ежедневно, без праздников и выходных. Доставка за МКАД и по России рассчитывается индивидуально. Самовывоз доступен из двух офисов компании.</p>
							<p class="price_text"><b>От 200р.</b></p>
						</div>
					</div>
				</section>
			</a>
		</div>
	</article>
</main>
<? include_once('php-templates/footer.php') ?>
</body>
</html>