<!doctype html>
<html>
<? include_once('../php-templates/head.php') ?>
<body>
<? include_once('../php-templates/header.php') ?>
<main>
	<article class="wrapper">
		<? include_once('../php-templates/advantages.php') ?>
		<section>
			<div>
				<h1 class="title">Изготовление угловых (банковских) штампов</h1>
				<p>
					Угловой штамп(банковский) используется при отсутствуют фирменные типографские или электронные бланки или для указания реквизитов на конверте.
					<b>Заказать изготовление угловых штампов</b> по имеющимся у нас макетам.</p>
				<p>Если Вы хотите изготовить штамп по оттиску, перейдите по <a
						href="/stamp/shtamps-po-ottisku">этой ссылке</a></p>
			</div>
			<form action="/form-handler.php" enctype="multipart/form-data" method="post">
				<?
				$info_text = 'Пожалуйста, дождитесь полной загрузки для взаимодействия с формой!';
				include('../php-templates/form/info.php')
				?>
				<fieldset>

					<legend>Форма заказа на изготовление угловых штампов</legend>
					<fieldset>
						<legend>Выберите время изготовления:</legend>
						<table class="main_table t_align_center table_no_border">
							<tbody>
							<tr>
								<?include_once('../php-templates/form/time_to_make_table.php')?>
							</tr>
							<tr class="maincolor_text bold">
								<td>500 р.</td>
								<td>700 р.</td>
								<td>900 р.</td>
							</tr>
							<tr>
								<td colspan="3">Цена указана за клише без оснастки</td>
							</tr>
							</tbody>
						</table>
					</fieldset>
					<fieldset>
						<legend>Выберите количество клише (по нашему или своему макету)</legend>
						<input type="hidden" value="true" name="diff_osn">
						<div class="tabs_cont">
							<div class="imp_tabs tab_active">
								Макеты 23мм x 40мм
							</div>
							<div class="imp_tabs">
								Макеты 39мм x 59мм
							</div>
							<div class="imp_tabs">
								Макеты 36мм x 75мм
							</div>
						</div>
						<? include_once('../php-templates/form/outputItems.php');
						//"data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
						$imprints = [
							[
								"name" => "Угловой штамп 23x40 без рамки",
								"price" => "500 р.", "data-price" => 'data-price0="500" data-price1="700" data-price2="900"',
								"image" => "bankovskiy_shtamp_1.png"
							],
							[
								"name" => "Угловой штамп 23x40 с рамкой",
								"price" => "500 р.", "data-price" => 'data-price0="500" data-price1="700" data-price2="900"',
								"image" => "bankovskiy_shtamp_2.png"
							]
						];
						$imprints_1 = [
							[
								"name" => "Угловой штамп 39x59 без рамки",
								"price" => "600 р.", "data-price" => 'data-price0="600" data-price1="800" data-price2="1200"',
								"image" => "bankovskiy_shtamp_3.png",
							],
							[
								"name" => "Угловой штамп 39x59 с рамкой",
								"price" => "600 р.", "data-price" => 'data-price0="600" data-price1="800" data-price2="1200"',
								"image" => "bankovskiy_shtamp_4.png",
							]
						];
						$imprints_2 = [
							[
								"name" => "Угловой штамп 36x75 без рамки",
								"price" => "700 р.", "data-price" => 'data-price0="700" data-price1="900" data-price2="1300"',
								"image" => "bankovskiy_shtamp_5.png",
							],
							[
								"name" => "Угловой штамп 36x75 с рамкой",
								"price" => "700 р.", "data-price" => 'data-price0="700" data-price1="900" data-price2="1300"',
								"image" => "bankovskiy_shtamp_6.png"
							]
						]
						?>
						<div class="item_container imprint_container">
							<? outputItem('imprint', $imprints, '/media/img/stamps/stamp/bankovskiy_shtamp/') ?>
						</div>
						<div class="item_container imprint_container" style="display:none;">
							<? outputItem('imprint', $imprints_1, '/media/img/stamps/stamp/bankovskiy_shtamp/') ?>
						</div>
						<div class="item_container imprint_container" style="display:none;">
							<? outputItem('imprint', $imprints_2, '/media/img/stamps/stamp/bankovskiy_shtamp/') ?>
						</div>
					</fieldset>
					<fieldset>
						<legend>Выберите оснастку</legend>
						<div class="item_container osnastka_container">
							<?
							$auto = [
								'shiny-S-826',
                                'Colop_S_200',
								'b_and_a_standart',
							];
							outputItem('osnastka', $auto);
							?>
						</div>
						<div class="item_container osnastka_container" style="display:none;">
							<?
							$auto = [
							        'Colop_Printer_55',
								'shiny-S-829',
								'b_and_a_standart',
							];
							outputItem('osnastka', $auto);
							?>
						</div>
						<div class="item_container osnastka_container" style="display:none;">
							<?
							$auto = [
								'colop_printer_c60',
                                'shiny-S-830',
								'b_and_a_standart',
							];
							outputItem('osnastka', $auto);
							?>
						</div>
					</fieldset>
					<? include_once('../php-templates/form/pay_and_delivery.php') ?>
				</fieldset>
			</form>
		</section>
	</article>
</main>
<? include_once('../php-templates/footer.php') ?>
</body>
</html>