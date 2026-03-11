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
				<h1 class="title">Изготовление штампов с адресом</h1>
				<p>
					<b>Адресный штамп</b> используется для нанесения обратного адреса на документах и конвертах. Адресные штампы применяются ИП или ООО, организациями и учреждениями различных уровней. Адресная печать изготавливается для указания видов связи с организацией. Адресный штамп используется в случае, если организация не имеет своего фирменного бланка с необходимой информацией.
					<b>Заказать изготовление адресных штампов</b> по имеющимся у нас макетам.</p>
				<p>Если Вы хотите изготовить штамп по оттиску, перейдите по <a
						href="/stamp/shtamps-po-ottisku">этой ссылке</a></p>
			</div>
			<form action="/form-handler.php" enctype="multipart/form-data" method="post">
				<?
				$info_text = 'Пожалуйста, дождитесь полной загрузки для взаимодействия с формой!';
				include('../php-templates/form/info.php');
				$info_text = 'В конце страницы будет таблица для проверки заказа.';
				include('../php-templates/form/info.php');
				?>
				<fieldset>

					<legend>Форма заказа на изготовление адресных штампов</legend>
					<fieldset>
						<legend>Выберите время изготовления:</legend>
						<table class="main_table t_align_center table_no_border">
							<tbody>
							<tr>
								<?include_once('../php-templates/form/time_to_make_table.php')?>
							</tr>
							<tr class="maincolor_text bold">
								<td>400 р.</td>
								<td>600 р.</td>
								<td>800 р.</td>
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
								Макеты 17мм x 46мм
							</div>
							<div class="imp_tabs">
								Макеты 23мм x 40мм
							</div>
							<div class="imp_tabs">
								Макеты 39мм x 59мм
							</div>
							<div class="imp_tabs">
								Макеты 37мм x 75мм
							</div>
						</div>
						<? include_once('../php-templates/form/outputItems.php');
						//"data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
						$imprints = [
							[
								"name" => "Адресный штамп 17x46 №1",
								"price" => '400 р.', "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "adresnyy_shtamp_1.png"
							],
							[
								"name" => "Адресный штамп 17x46 №2",
								"price" => '400 р.', "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "adresnyy_shtamp_2.png"
							],
							[
								"name" => "Адресный штамп 17x46 №3",
								"price" => '400 р.', "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "adresnyy_shtamp_3.png"
							]
						];
						$imprints_1 = [
							[
								"name" => "Адресный штамп 23x40 №1",
								"price" => "500 р.", "data-price" => 'data-price0="500" data-price1="700" data-price2="900"',
								"image" => "adresnyy_shtamp_4.png",
							],
							[
								"name" => "Адресный штамп 23x40 №2",
								"price" => "500 р.", "data-price" => 'data-price0="500" data-price1="700" data-price2="900"',
								"image" => "adresnyy_shtamp_5.png",
							]
						];
						$imprints_2 = [
							[
								"name" => "Адресный штамп 39x59 №1",
								"price" => "600 р.", "data-price" => 'data-price0="600" data-price1="800" data-price2="1200"',
								"image" => "adresnyy_shtamp_6.png",
							],
							[
								"name" => "Адресный штамп 39x59 №2",
								"price" => "600 р.", "data-price" => 'data-price0="600" data-price1="800" data-price2="1200"',
								"image" => "adresnyy_shtamp_7.png",
							]
						];
						$imprints_3 = [
							[
								"name" => "Адресный штамп 37x75 №1",
								"price" => "700 р.", "data-price" => 'data-price0="700" data-price1="900" data-price2="1300"',
								"image" => "adresnyy_shtamp_8.png",
							],
							[
								"name" => "Адресный штамп 37x75 №2",
								"price" => "700 р.", "data-price" => 'data-price0="700" data-price1="900" data-price2="1300"',
								"image" => "adresnyy_shtamp_9.png",
							]
						];
						?>
						<div class="item_container imprint_container">
							<? outputItem('imprint', $imprints, '/media/img/stamps/stamp/adresnyy_shtamp/') ?>
						</div>
						<div class="item_container imprint_container" style="display:none;">
							<? outputItem('imprint', $imprints_1, '/media/img/stamps/stamp/adresnyy_shtamp/') ?>
						</div>
						<div class="item_container imprint_container" style="display:none;">
							<? outputItem('imprint', $imprints_2, '/media/img/stamps/stamp/adresnyy_shtamp/') ?>
						</div>
						<div class="item_container imprint_container" style="display:none;">
							<? outputItem('imprint', $imprints_3, '/media/img/stamps/stamp/adresnyy_shtamp/') ?>
						</div>
					</fieldset>
					<fieldset>
						<legend>Выберите оснастку</legend>
						<div class="item_container osnastka_container">
							<?
							$auto = [
								'colop_printer_c30',
                                'shiny-S-843',
								'b_and_a_standart',
							];
							outputItem('osnastka', $auto);
							?>
						</div>
						<div class="item_container osnastka_container" style="display:none;">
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