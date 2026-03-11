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
				<h1 class="title">Изготовление штампов "Контрольные экземпляры"</h1>
				<p>Изготовление штампов "Контрольные экземпляры" по имеющимся у нас макетам.</p>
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
					<legend>Форма заказа на изготовление штампов "Контрольные экземпляры"</legend>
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
						<div class="tabs_cont">
							<div class="imp_tabs tab_active">Макеты с рамкой</div>
							<div class="imp_tabs">Макеты без рамки</div>
						</div>
						<? include_once('../php-templates/form/outputItems.php');
						$imp = [//"data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
							/*[
								"name" => "Макет клиента",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "../client_layout_stamp.png?date=20200212"
							],*/
							[
								"name" => "Штамп  Экземпляр поставщика №1 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_1.png"
							],
							[
								"name" => "Штамп  Экземпляр заказчика №2 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_2.png"
							],
							[
								"name" => "Штамп  Контрольный экземпляр №3 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_3.png"
							],
							[
								"name" => "Штамп  Рабочий экземпляр №4 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_4.png"
							],
							[
								"name" => "Штамп  Подписать и вернуть №5 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_5.png"
							],
							[
								"name" => "Штамп  Экземпляр ООО №6 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_6.png"
							],
							[
								"name" => "Штамп  Экземпляр ИП №7 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_7.png"
							],
							[
								"name" => "Штамп  Вернуть с печатью и подписью №8 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_8.png"
							],
							[
								"name" => "Штамп  Подлежит возврату №9 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_9.png"
							],
							[
								"name" => "Штамп  Вернуть по адресу №10 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_10.png"
							],
							[
								"name" => "Штамп  Вернуть в  №11 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_11.png"
							],
							[
								"name" => "Штамп  Вернуть в  №12 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_12.png"
							],
							[
								"name" => "Штамп  Вернуть экземпляр №13 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_13.png"
							],
							[
								"name" => "Штамп  Вернуть экземпляр №14 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_14.png"
							],
							[
								"name" => "Штамп  Вернуть по адресу №15 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_15.png"
							],
							[
								"name" => "Штамп  Вернуть по адресу №16 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_16.png"
							],
							[
								"name" => "Штамп  Возвратный экземпляр №17 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_17.png"
							],
							[
								"name" => "Штамп  Возвратный экземпляр ИП №18 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_18.png"
							],
							[
								"name" => "Штамп  Контрольный экземпляр №19 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_19.png"
							],
							[
								"name" => "Штамп  Контрольный экземпляр ИП №20 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_20.png"
							],
							[
								"name" => "Штамп  Комплект документов №21 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_21.png"
							],
							[
								"name" => "Штамп  Комплект документов ИП №22 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_22.png"
							],
							[
								"name" => "Штамп  Копия документов  №23 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_23.png"
							],
							[
								"name" => "Штамп  Копия документов  ИП №24 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_24.png"
							],
							[
								"name" => "Штамп  Экземпляр подписать  №25 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_25.png"
							],
							[
								"name" => "Штамп  Экземпляр подписать и вернуть №26 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_26.png"
							],
							[
								"name" => "Штамп  Экземпляр ООО подлежит возврату №27 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_27.png"
							],
							[
								"name" => "Штамп  Экземпляр подлежит возврату №28 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_28.png"
							],
							[
								"name" => "Штамп  Комплект документов  подписать №29 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_29.png"
							],
							[
								"name" => "Штамп  Комплект документов  подписать и вернуть№30 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_30.png"
							],
							[
								"name" => "Штамп  Комплект документов  №31 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_31.png"
							],
							[
								"name" => "Штамп  Комплект документов  ООО подлежит возврату №32 с рамкой",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_s_ramkoy_32.png"
							]
						];
						$imp_1 = [
							/*[
								"name" => "Макет клиента",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "../client_layout_stamp.png?date=20200212"
							],*/
							[
								"name" => "Штамп  Экземпляр поставщика №1",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_1.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Экземпляр заказчика №2",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_2.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Контрольный экземпляр №3",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_3.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Рабочий экземпляр №4",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_4.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Подписать и вернуть №5",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_5.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Экземпляр ООО №6",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_6.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Экземпляр ИП №7",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_7.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Вернуть с печатью и подписью №8",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_8.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Подлежит возврату №9",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_9.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Вернуть по адресу №10",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_10.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Вернуть в  №11",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_11.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Вернуть в  №12",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_12.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Вернуть экземпляр №13",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_13.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Вернуть экземпляр №14",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_14.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Вернуть по адресу №15",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_15.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Вернуть по адресу №16",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_16.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Возвратный экземпляр №17",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_17.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Возвратный экземпляр ИП №18",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_18.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Контрольный экземпляр №19",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_19.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Контрольный экземпляр ИП №20",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_20.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Комплект документов №21",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_21.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Комплект документов ИП №22",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_22.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Копия документов  №23",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_23.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Копия документов  ИП №24",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_24.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Экземпляр подписать  №25",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_25.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Экземпляр подписать и вернуть №26",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_26.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Экземпляр ООО подлежит возврату №27",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_27.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Экземпляр подлежит возврату №28",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_28.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Комплект документов  подписать №29",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_29.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Комплект документов  подписать и вернуть№30",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_30.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Комплект документов  №31",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_31.png?date=20191105-2"
							],
							[
								"name" => "Штамп  Комплект документов  ООО подлежит возврату №32",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "kontrolnyy_ekzemplyar_bez_ramki_32.png?date=20191105-2"
							]
						]
						?>
						<div class="item_container imprint_container">
							<? outputItem('imprint', $imp, '/media/img/stamps/stamp/kontrolnyye_ekzemplyary_s_ramkoy/') ?>
						</div>
						<div class="item_container imprint_container" style="display:none;">
							<? outputItem('imprint', $imp_1, '/media/img/stamps/stamp/kontrolnyye_ekzemplyary_bez_ramki/') ?>
						</div>
					</fieldset>
					<fieldset>
						<legend>Выберите оснастку</legend>
						<div class="item_container osnastka_container">
							<?
							$auto = [
								'colop_c30',
                                'shiny-S-843',
								'standart_stamp',
								'stamp_without',
							];
							outputItem('osnastka', $auto);
							?>
						</div>
					</fieldset>
					<? include_once('../php-templates/form/pay_and_delivery.php') ?>
				</fieldset>
				<script>
					assignTabsTheirBlocks('imp_tabs', 'imprint_container', 'tab_active');
				</script>
			</form>
		</section>
	</article>
</main>
<? include_once('../php-templates/footer.php') ?>
</body>
</html>