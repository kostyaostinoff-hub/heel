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
				<h1 class="title">Заказать печать ИП</h1>
				<p>Компания «Печать за Час» (Москва) выполняет срочные заказы на
					<b>изготовление печатей для ИП</b>. Мы изготавливаем печать ИП по нашим макетам или макетам заказчика. Сделать печать Индивидуального Предпринимателя очень просто, достаточно оформить заказ на сайте или по телефону. Готовые печати курьеры оперативно доставят по нужному адресу. Вы также можете купить печать ИП в наших офисах.
					<b>Заказать печать для ИП</b> можно прямо сейчас!</p>
				<p>Если Вы хотите изготовить печать ИП по оттиску – <a
						href="/pechati/pechati-po-ottisku">перейдите по этой ссылке</a></p>
			</div>
			<form action="/form-handler.php" enctype="multipart/form-data" method="post">
				<?
				$info_text = 'Пожалуйста, дождитесь полной загрузки для взаимодействия с формой!';
				include('../php-templates/form/info.php');
				$info_text = 'В конце страницы будет таблица для проверки заказа.';
				include('../php-templates/form/info.php');
				?>
				<fieldset>
					<legend>Форма заказа на изготовление печатей ИП</legend>
					<fieldset>
						<legend>Выберите время изготовления:</legend>
						<table class="main_table t_align_center table_no_border">
							<tbody>
							<tr>
								<? include_once('../php-templates/form/time_to_make_table.php') ?>
							</tr>
							<tr class="maincolor_text">
								<td><s>450 р.</s></td>
								<td><s>800 р.</s></td>
								<td><s>1150 р.</s></td>
							</tr>
							<tr class="highlighted_text">
								<td>350 р.</td>
								<td>700 р.</td>
								<td>1050 р.</td>
							</tr>
							<tr>
								<td colspan="3">Цена указана за клише по стандартному макету - без оснастки. </td>
							</tr>
							<tr>
								<td colspan="3">Внимание: Cкидка на клише действует на заказы оформленные через сайт!
							</tbody>
						</table>
					</fieldset>
					<fieldset>
						<legend>Выберите количество клише (по нашему или своему макету)</legend>
						<div class="tabs_cont">
							<div class="imp_tabs tab_active">Стандартные макеты</div>
							<div class="imp_tabs">Оригинальные макеты</div>
							<div class="imp_tabs">Для документов</div>
							<div class="imp_tabs">Печати самозанятого</div>
						</div>
						<? include_once('../php-templates/form/outputItems.php');
						$imp_1 = [
							[
								"name" => "Создание макета по Вашим требованиям",
								"price" => '1550 р.', "data-price" => 'data-price0="2050" data-price1="1650" data-price2="2550"',
								"image" => "dizain.jpg",
								"alt" => "Создание макета",
							],
							[
								"name" => "Стандартная Печать ИП №1",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip1.png",
								"alt" => "Макет ИП-1",
							],
							[
								"name" => "Стандартная Печать ИП №2",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip2.png",
								"alt" => "Макет ИП-2",
							],
							[
								"name" => "Стандартная Печать ИП №3",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip3.png",
								"alt" => "Макет ИП-3",
							],
							[
								"name" => "Стандартная Печать ИП №4",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip4.png",
								"alt" => "Макет ИП-4",
							],
							[
								"name" => "Стандартная Печать ИП №5",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip5.png",
								"alt" => "Макет ИП-5",
							],
							[
								"name" => "Стандартная Печать ИП №6",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip6.png",
								"alt" => "Макет ИП-6",

							],
							[
								"name" => "Стандартная Печать ИП №7",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip7.png",
								"alt" => "Макет ИП-7",
							],
							[
								"name" => "Стандартная Печать ИП №8",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip8.png",
								"alt" => "Макет ИП-8",
							],
							[
								"name" => "Стандартная Печать ИП №9",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip9.png",
								"alt" => "Макет ИП-9",
							],
							[
								"name" => "Стандартная Печать ИП №10",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip10.png",
								"alt" => "Макет ИП-10",
							],
							[
								"name" => "Стандартная Печать ИП №11",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip11.png",
								"alt" => "Макет ИП-11",
							],
							[
								"name" => "Стандартная Печать ИП №12",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip12.png",
								"alt" => "Макет ИП-12",
							],
							[
								"name" => "Стандартная Печать ИП №13",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip13.png",
								"alt" => "Макет ИП-13",
							],
							[
								"name" => "Стандартная Печать ИП №14",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip14.png",
								"alt" => "Макет ИП-14",
							],
							[
								"name" => "Стандартная Печать ИП №15",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip15.png",
								"alt" => "Макет ИП-15",
							],
							[
								"name" => "Стандартная Печать ИП №16",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip16.png",
								"alt" => "Макет ИП-16",
							],
							[
								"name" => "Стандартная Печать ИП №17",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip17.png",
								"alt" => "Макет ИП-17",
							],
							[
								"name" => "Стандартная Печать ИП №18",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip18.png",
								"alt" => "Макет ИП-18",
							],
							[
								"name" => "Стандартная Печать ИП №19",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip19.png",
								"alt" => "Макет ИП-19",
							],
							[
								"name" => "Стандартная Печать ИП №20",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip20.png",
								"alt" => "Макет ИП-20",
							],
							[
								"name" => "Стандартная Печать ИП №21",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip21.png",
								"alt" => "Макет ИП-21",
							],
							[
								"name" => "Стандартная Печать ИП №22",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip22.png",
								"alt" => "Макет ИП-22",
							],
							[
								"name" => "Стандартная Печать ИП №23",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip23.png",
								"alt" => "Макет ИП-23",
							],
							[
								"name" => "Стандартная Печать ИП №24",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "ip24.png",
								"alt" => "Макет ИП-24",
							]

						];
						$imp = [
							[
								"name" => "Создание макета по Вашим требованиям",
								"price" => '1550 р.', "data-price" => 'data-price0="1550" data-price1="2050" data-price2="2550"',
								"image" => "dizain.jpg",
							],							[
								"name" => "Оригинальная печать ИП №25",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip25.jpg",
								"alt" => "Макет ИП-25",
							],
							[
								"name" => "Оригинальная печать ИП №26",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip26.jpg",
								"alt" => "Макет ИП-26",
							],
							[
								"name" => "Оригинальная печать ИП №27",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip27.jpg",
								"alt" => "Макет ИП-27",

							],
							[
								"name" => "Оригинальная печать ИП №28",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip28.jpg",
								"alt" => "Макет ИП-28",
							],
							[
								"name" => "Оригинальная печать ИП №29",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip29.jpg",
								"alt" => "Макет ИП-29",
							],
							[
								"name" => "Оригинальная печать ИП №30",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip30.jpg",
								"alt" => "Макет ИП-30",
							],
							[
								"name" => "Оригинальная печать ИП №31",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip31.jpg",
								"alt" => "Макет ИП-31",
							],
							[
								"name" => "Оригинальная печать ИП №32",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip32.jpg",
								"alt" => "Макет ИП-32",
							],
							[
								"name" => "Оригинальная печать ИП №33",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip33.jpg",
								"alt" => "Макет ИП-33",
							],
							[
								"name" => "Оригинальная печать ИП №34",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip34.jpg",
								"alt" => "Макет ИП-34",
							],
							[
								"name" => "Оригинальная печать ИП №35",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip35.jpg",
								"alt" => "Макет ИП-35",
							],
							[
								"name" => "Оригинальная печать ИП №36",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip36.jpg",
								"alt" => "Макет ИП-36",
							],
							[
								"name" => "Оригинальная печать ИП №37",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip37.jpg",
								"alt" => "Макет ИП-37",
							],
							[
								"name" => "Оригинальная печать ИП №38",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip38.jpg",
								"alt" => "Макет ИП-38",
							],
							[
								"name" => "Оригинальная печать ИП №39",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip39.jpg",
								"alt" => "Макет ИП-39",
							],
							[
								"name" => "Оригинальная печать ИП №40",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip40.jpg",
								"alt" => "Макет ИП-40",
							],
							[
								"name" => "Оригинальная печать ИП №41",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip41.jpg",
								"alt" => "Макет ИП-41",
							],
							[
								"name" => "Оригинальная печать ИП №42",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip42.jpg",
								"alt" => "Макет ИП-42",
							],
							[
								"name" => "Оригинальная печать ИП №43",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip43.jpg",
								"alt" => "Макет ИП-43",
							],
							[
								"name" => "Оригинальная печать ИП №44",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip44.jpg",
								"alt" => "Макет ИП-44",
							],
							[
								"name" => "Оригинальная печать ИП №45",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip45.jpg",
								"alt" => "Макет ИП-45",
							],
							[
								"name" => "Оригинальная печать ИП №46",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "ip46.jpg",
								"alt" => "Макет ИП-46",
							]
						];
						$imp_2 = [
							[
								"name" => "Дополнительная печать по стандартному макету с надписью Для Документов",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "dlya_dokumentov_ip.jpg",
								"alt" => "Для документов",
							],
							[
								"name" => "Дополнительная печать по оригинальному макету с надписью Для Документов",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "dlya_dokumentov_ip.jpg",
								"alt" => "Для документов 1",

							]
						];
						$imp_3 = [
							
							[
								"name" => "Печать Самозанятого №1",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "pechat-samozanyatyago-maket-1.jpg",
								"alt" => "Макет печати Самозанятого-1",

							],
							[
								"name" => "Печать Самозанятого №2",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "pechat-samozanyatyago-maket-2.jpg",
								"alt" => "Макет печати Самозанятого-2",

							],
							[
								"name" => "Печать Самозанятого №3",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "pechat-samozanyatyago-maket-3.jpg",
								"alt" => "Макет печати Самозанятого-3",

							],
							[
								"name" => "Печать Самозанятого №4",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "pechat-samozanyatyago-maket-4.jpg",
								"alt" => "Макет печати Самозанятого-4",

							],
							[
								"name" => "Печать Самозанятого №5",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "pechat-samozanyatyago-maket-5.jpg",
								"alt" => "Макет печати Самозанятого-5",

							],
							[
								"name" => "Печать Самозанятого №6",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "pechat-samozanyatyago-maket-6.jpg",
								"alt" => "Макет печати Самозанятого-6",

							],
							[
								"name" => "Печать Самозанятого №7",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "pechat-samozanyatyago-maket-7.jpg",
								"alt" => "Макет печати Самозанятого-7",

							],
							[
								"name" => "Печать Самозанятого №8",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "pechat-samozanyatyago-maket-8.jpg",
								"alt" => "Макет печати Самозанятого-8",

							],
							[
								"name" => "Печать Самозанятого №9",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "pechat-samozanyatyago-maket-9.jpg",
								"alt" => "Макет печати Самозанятого-9",

							],
							[
								"name" => "Печать Самозанятого №10",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "pechat-samozanyatyago-maket-10.jpg",
								"alt" => "Макет печати Самозанятого-10",

							],
							[
								"name" => "Печать Самозанятого №11",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "pechat-samozanyatyago-maket-11.jpg",
								"alt" => "Макет печати Самозанятого-11",

							],
							[
								"name" => "Печать Самозанятого №12",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "pechat-samozanyatyago-maket-12.jpg",
								"alt" => "Макет печати Самозанятого-12",

							],
							[
								"name" => "Печать Самозанятого №13",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "pechat-samozanyatyago-maket-13.jpg",
								"alt" => "Макет печати Самозанятого-13",

							],
							[
								"name" => "Печать Самозанятого №14",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "pechat-samozanyatyago-maket-14.jpg",
								"alt" => "Макет печати Самозанятого-14",

							],
							[
								"name" => "Печать Самозанятого №15",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "pechat-samozanyatyago-maket-15.jpg",
								"alt" => "Макет печати Самозанятого-15",
							
							],
						];
						$imp_4 = [
							
							[
								"name" => "Визитка 90х50 (100шт) Печать с одной стороны",
								"price" => '950 р.', "data-price" => 'data-price0="950"',
								"image" => "vizitka_100.jpg",
								"alt" => "Визитка 90х50 одна сторона",
							],
							[
								"name" => "Визитка 90х50 (100шт) Печать с двух сторон",
								"price" => '1350 р.', "data-price" => 'data-price0="1350"',
								"image" => "vizitka_100.jpg",
								"alt" => "Визитка 90х50 две стороны",
							],
							[
								"name" => "Визитка 90х50 (500шт) Печать с одной стороны",
								"price" => '1650 р.', "data-price" => 'data-price0="1650"',
								"image" => "vizitka_500.jpg",
								"alt" => "Визитка 90х50 одна сторона",
							],
							[
								"name" => "Визитка 90х50 (500шт) Печать с двух сторон",
								"price" => '2050 р.', "data-price" => 'data-price0="2050"',
								"image" => "vizitka_500.jpg",
								"alt" => "Визитка 90х50 две стороны",
							],
							[
								"name" => "Визитка 90х50 (1000 шт) Печать с одной стороны",
								"price" => '1950 р.', "data-price" => 'data-price0="1950"',
								"image" => "vizitka_1000.jpg",
								"alt" => "Визитка 90х50 одна сторона",
							],
							[
								"name" => "Визитка 90х50 (1000 шт) Печать с двух сторон",
								"price" => '2350 р.', "data-price" => 'data-price0="2350"',
								"image" => "vizitka_1000.jpg",
								"alt" => "Визитка 90х50 две стороны",
							]

						];
						?>
						<div class="item_container imprint_container">
							<? outputItem('imprint', $imp_1, '/media/img/stamps/pechat/new_pechat/') ?>
						</div>
						<div class="item_container imprint_container" style="display:none;">
							<? outputItem('imprint', $imp, '/media/img/stamps/pechat/new_pechat/') ?>
						</div>
						<div class="item_container imprint_container" style="display:none;">
							<? outputItem('imprint', $imp_2, '/media/img/stamps/pechat/new_pechat/') ?>
						</div>
						<div class="item_container imprint_container" style="display:none;">
							<? outputItem('imprint', $imp_3, '/media/img/stamps/pechat/new_pechat/') ?>
						</div>
						<div class="item_container imprint_container" style="display:none;">
							<? outputItem('imprint', $imp_4, '/media/img/stamps/pechat/new_pechat/') ?>
						</div>
					</fieldset>
					<fieldset>
						<legend>Выберите оснастку</legend>
						<div class="tabs_cont">
							<div class="osn_tabs tab_active">Автоматические оснастки</div>
							<div class="osn_tabs">Карманные оснастки</div>
							<div class="osn_tabs">Профессиональные</div>
							<div class="osn_tabs">Стандартные оснастки</div>
                            <div class="osn_tabs">Добавьте к заказу</div>
						</div>
						<div class="item_container osnastka_container">
							<?
                            $auto = [
                                'ideal_46042',
                                'colop_printer_r40',
                                'trodat_printy_4642',
								'ideal_4924',
                                'colop_printer_r40_box',
								'Shiny-R-542',
                            ];
							outputItem('osnastka', $auto);
							?>
						</div>
						<div class="item_container osnastka_container" style="display:none;">
							<?
							$pocket = [
                                				'trodat_micro_printy_r40',
								'colop_mouse_r40',
								'shiny_elite_42',
								'colop_pocket_r40',
                                				'crym_40',
								'tech_40',
								'tech_40К',
								'NLO_40',
								'Disco_40',
								'Compact_40',
								'Compact_40K',
								
							];
							outputItem('osnastka', $pocket);
							?>
						</div>
						<div class="item_container osnastka_container" style="display:none;">
							<?
							$prof = [

								'trodat_52045',
								'shiny_H-6010',
								'colop_3040'
								
							];
							outputItem('osnastka', $prof);
							?>
						</div>
						<div class="item_container osnastka_container" style="display:none;">
							<?
							$standart = [
								'standart',
								'semi_auto40',
								'without'
							];
							outputItem('osnastka', $standart);
							?>
						</div>
                        <div class="item_container osnastka_container" style="display:none;">
                            <?
                            $stuff = [
                                'shiny_sp1',
                                'shiny_sp2',
                                'shiny_sp3',
                                'blue_paint',
                                'file_cdr',
                            ];
                            outputItem('osnastka', $stuff);
                            ?>
                        </div>
					</fieldset>
					<? include_once('../php-templates/form/legal_entity_data.php') ?>
					<? include_once('../php-templates/form/pay_and_delivery.php') ?>
				</fieldset>

			</form>
			<script>
				assignTabsTheirBlocks('osn_tabs', 'osnastka_container', 'tab_active');
				assignTabsTheirBlocks('imp_tabs', 'imprint_container', 'tab_active');
			</script>
		</section>
	</article>
</main>
<? include_once('../php-templates/footer.php') ?>
</body>
</html>
