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
				<h1 class="title">Заказать печать организации</h1>
				<p>Компания «Печать за Час» (Москва) выполняет срочные заказы на
					<strong>изготовление печатей организаций</strong>. Мы изготавливаем печать организации по нашим макетам или макетам заказчика. Сделать печать организации очень просто, достаточно оформить заказ на сайте или по телефону. Готовые печати курьеры оперативно доставят по нужному адресу. Купить печать организации можно и в наших офисах.
					<strong>Заказать печать организации</strong> можно прямо сейчас!</p>
				<p>Если Вы хотите изготовить печать организации по оттиску – <a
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
					<legend>Форма заказа на изготовление печатей ООО</legend>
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
							<div class="imp_tabs">Печать Самозанятого</div>

						</div>
						<? include_once('../php-templates/form/outputItems.php');
						$imp_1 = [
							[
								"name" => "Создание макета по Вашим требованиям",
								"price" => '1550 р.', "data-price" => 'data-price0="1550" data-price1="2050" data-price2="2550"',
								"image" => "dizain.jpg",
								"alt" => "Индивидуальный дизайн",
							],

							[
								"name" => "Оригинальная печать ООО №25",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o25.jpg",
								"alt" => "Макет ООО-25",

							],
							[
								"name" => "Оригинальная печать ООО №26",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o26.jpg",
								"alt" => "Макет ООО-26",

							],
							[
								"name" => "Оригинальная печать ООО №27",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o27.jpg",
								"alt" => "Макет ООО-27",

							],
							[
								"name" => "Оригинальная печать ООО №28",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o28.jpg",
								"alt" => "Макет ООО-28",

							],
							[
								"name" => "Оригинальная печать ООО №29",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o29.jpg",
								"alt" => "Макет ООО-29",

							],
							[
								"name" => "Оригинальная печать ООО №30",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o30.jpg",
								"alt" => "Макет ООО-30",

							],
							[
								"name" => "Оригинальная печать ООО №31",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o31.jpg",
								"alt" => "Макет ООО-31",

							],
							[
								"name" => "Оригинальная печать ООО №32",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o32.jpg",
								"alt" => "Макет ООО-32",

							],
							[
								"name" => "Оригинальная печать ООО №33",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o33.jpg",
								"alt" => "Макет ООО-33",

							],
							[
								"name" => "Оригинальная печать ООО №34",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o34.jpg",
								"alt" => "Макет ООО-34",

							],
							[
								"name" => "Оригинальная печать ООО №35",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o35.jpg",
								"alt" => "Макет ООО-35",

							],
							[
								"name" => "Оригинальная печать ООО №36",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o36.jpg",
								"alt" => "Макет ООО-36",

							],
							[
								"name" => "Оригинальная печать ООО №37",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o37.jpg",
								"alt" => "Макет ООО-37",

							],
							[
								"name" => "Оригинальная печать ООО №38",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o38.jpg",
								"alt" => "Макет ООО-38",

							],
							[
								"name" => "Оригинальная печать ООО №39",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o39.jpg",
								"alt" => "Макет ООО-39",

							],
							[
								"name" => "Оригинальная печать ООО №40",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o40.jpg",
								"alt" => "Макет ООО-40",

							],
							[
								"name" => "Оригинальная печать ООО №41",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o41.jpg",
								"alt" => "Макет ООО-41",

							],
							[
								"name" => "Оригинальная печать ООО №42",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o42.jpg",
								"alt" => "Макет ООО-42",

							],
							[
								"name" => "Оригинальная печать ООО №43",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o43.jpg",
								"alt" => "Макет ООО-43",

							],
							[
								"name" => "Оригинальная печать ООО №44",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o44.jpg",
								"alt" => "Макет ООО-44",

							],
							[
								"name" => "Оригинальная печать ООО №45",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o45.jpg",
								"alt" => "Макет ООО-45",

							],
							[
								"name" => "Оригинальная печать ООО №46",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o46.jpg",
								"alt" => "Макет ООО-46",

							],
							[
								"name" => "Оригинальная печать ООО №47",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o47.jpg",
								"alt" => "Макет ООО-47",

							],
							[
								"name" => "Оригинальная печать ООО №48",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o48.jpg",
								"alt" => "Макет ООО-48",
							],
							[
								"name" => "Оригинальная печать ООО №49",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o49.jpg",
								"alt" => "Макет ООО-49",
							],
							[
								"name" => "Оригинальная печать ООО №50",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o50.jpg",
								"alt" => "Макет ООО-50",
							],
							[
								"name" => "Оригинальная печать ООО №51",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
								"image" => "o51.jpg",
								"alt" => "Макет ООО-51",
							]
						];
						$imp = [
							[
								"name" => "Создание макета по Вашим требованиям",
								"price" => '1550 р.', "data-price" => 'data-price0="1550" data-price1="2050" data-price2="2550"',
								"image" => "dizain.jpg"
							],							
							[
								"name" => "Стандартная печать ООО №1",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o1.png",
								"alt" => "Макет ООО-1",

							],
							[
								"name" => "Стандартная печать ООО №2",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o2.png",
								"alt" => "Макет ООО-2",

							],
							[
								"name" => "Стандартная печать ООО №3",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o3.png",
								"alt" => "Макет ООО-3",

							],
							[
								"name" => "Стандартная печать ООО №4",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o4.png",
								"alt" => "Макет ООО-4",

							],
							[
								"name" => "Стандартная печать ООО №5",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o5.png",
								"alt" => "Макет ООО-5",

							],
							[
								"name" => "Стандартная печать ООО №6",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o6.png",
								"alt" => "Макет ООО-6",

							],
							[
								"name" => "Стандартная печать ООО №7",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o7.png",
								"alt" => "Макет ООО-7",

							],
							[
								"name" => "Стандартная печать ООО №8",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o8.png",
								"alt" => "Макет ООО-8",

							],
							[
								"name" => "Стандартная печать ООО №9",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o9.png",
								"alt" => "Макет ООО-9",

							],
							[
								"name" => "Стандартная печать ООО №10",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o10.png",
								"alt" => "Макет ООО-10",

							],
							[
								"name" => "Стандартная печать ООО №11",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o11.png",
								"alt" => "Макет ООО-11",

							],
							[
								"name" => "Стандартная печать ООО №12",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o12.png",
								"alt" => "Макет ООО-12",

							],
							[
								"name" => "Стандартная печать ООО №13",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o13.png",
								"alt" => "Макет ООО-13",

							],
							[
								"name" => "Стандартная печать ООО №14",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o14.png",
								"alt" => "Макет ООО-14",

							],
							[
								"name" => "Стандартная печать ООО №15",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o15.png",
								"alt" => "Макет ООО-15",

							],
							[
								"name" => "Стандартная печать ООО №16",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o16.png",
								"alt" => "Макет ООО-16",

							],
							[
								"name" => "Стандартная печать ООО №17",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o17.png",
								"alt" => "Макет ООО-17",

							],
							[
								"name" => "Стандартная печать ООО №18",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o18.png",
								"alt" => "Макет ООО-18",

							],
							[
								"name" => "Стандартная печать ООО №19",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o19.png",
								"alt" => "Макет ООО-19",

							],
							[
								"name" => "Стандартная печать ООО №20",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o20.png",
								"alt" => "Макет ООО-20",

							],
							[
								"name" => "Стандартная печать ООО №21",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o21.png",
								"alt" => "Макет ООО-21",

							],
							[
								"name" => "Стандартная печать ООО №22",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o22.png",
								"alt" => "Макет ООО-22",

							],
							[
								"name" => "Стандартная печать ООО №23",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o23.png",
								"alt" => "Макет ООО-23",

							],
							[
								"name" => "Стандартная печать ООО №24",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "o24.png",
								"alt" => "Макет ООО-24",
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

							]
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
						$imp_2 = [
							
							[
								"name" => "Дополнительная печать по стандартному макету с надписью Для Документов",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="700" data-price2="1050"',
								"image" => "dlya_dokumentov_ooo.jpg",
								"alt" => "Для документов",
							],
							[
								"name" => "Дополнительная печать по оригинальному макету с надписью Для Документов",
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="850" data-price2="1250"',
								"image" => "dlya_dokumentov_ooo.jpg",
								"alt" => "Для документов 1",

							],
						
						];
						?>
						<div class="item_container imprint_container">
							<? outputItem('imprint', $imp, '/media/img/stamps/pechat/new_pechat/') ?>
						</div>
						<div class="item_container imprint_container" style="display:none;">
							<? outputItem('imprint', $imp_1, '/media/img/stamps/pechat/new_pechat/') ?>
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
