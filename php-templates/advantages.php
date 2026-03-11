<?php
if (stripos($_SERVER['REQUEST_URI'], 'php-templates')) {
	header('Location: https://google.com');
}
?>

<section id="advantages">
	<a class="form_open no_decor shadow_box">
		<div>
			<img src="/media/img/advantages/1.png" alt="">
		</div>
		<div>
			<p class="highlighted_text">Только из резины</p>
			<p>Высокое качество</p>
		</div>
	</a>
	<a href="/dostavka-pechatej" class="no_decor shadow_box">
		<div>
			<img src="/media/img/advantages/2.png" alt="">
		</div>
		<div>
			<p class="highlighted_text">Быстрая доставка</p>
			<p>Доставка от 400 р.</p>
		</div>
	</a>
	<a href="/kontakti" class="no_decor shadow_box">
		<div>
			<img src="/media/img/advantages/3.png" alt="">
		</div>
		<div>
			<p class="highlighted_text">Без выходных</p>
			<p>Прием заявок 24/7</p>
		</div>
	</a>
	<a class="form_open no_decor shadow_box">
		<div>
			<img src="/media/img/advantages/4.png" alt="">
		</div>
		<div>
			<p class="highlighted_text">Гарантия 5 лет</p>
			<p>Срок службы 10 лет</p>
		</div>
	</a>
	<div>
		<p><a href="tel:+79067354745"><b>+7(906)735-47-45</b></a></p>
		<button class="ask_to_call">Быстрый заказ</button>
	</div>
</section>
<?include_once('metro.php')?>