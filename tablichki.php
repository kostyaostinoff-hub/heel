<!doctype html>
<html>
<? include_once('php-templates/head.php') ?>
<body>
<? include_once('php-templates/header.php') ?>
<main>
	<article class="wrapper">
		<?
		$text_for_block = 'Высококачественное производcтво на <span>американском</span> оборудовании!';
		include_once('php-templates/text-block.php') ?>
		<section>
			<h1 class="title">Изготовление офисных табличек</h1>
			<?
			$info_text = 'Мы изготавливаем таблички <b>только из европейского пластика</b>, тем самым гарантируя высокое качество продукта.';
			include('php-templates/form/info.php');
			?>
			<p>
				<b>Офисная табличка</b> — неотъемлемая часть любой серьезной организации, качество ее исполнения передает статус компании и настраивает клиента на соотвествющий уровень качества услуг.
			</p>
			<div class="flex_50 tablichka">
				<div>
					<img src="/media/img/tabl/tablichka.jpg" alt="Офисная табличка">
				</div>
				<div>
					<table class="main_table t_align_center">
						<tbody>
						<tr>
							<th>На завтра</th>
							<th>Сегодня</th>
							<th>За 30 мин.</th>
						</tr>
						<tr class="maincolor_text">
							<td><s>От 2500 р.</s></td>
							<td><s>От 2700 р.</s></td>
							<td><s>От 3900 р.</s></td>
						</tr>
						<tr class="highlighted_text">
							<td>От 1800 р.</td>
							<td>От 2300 р.</td>
							<td>От 3200 р.</td>
						</tr>
						</tbody>
					</table>
				</div>
			</div>
			<p><b>Для консультации и заказа обращайтесь по тел. <a href="tel:+79687454745">+7(968)745-47-45</a>, <a href="tel:+79067354745">+7(906)735-47-45</a>.</b></p>
		</section>
	</article>
</main>
<? include_once('php-templates/footer.php') ?>
</body>
</html>