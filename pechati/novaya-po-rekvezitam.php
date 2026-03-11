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
				<h1 class="title">Изготовление новых печатей</h1>
				<p>Если Вы только зарегестрировали компанию и Вам нужно <strong>изготовить
						печать</strong>, то Вы можете это сделать в нашей компании. Для этого
					нужно оформить заказ, в котором указать реквизиты компании, и оставить
					телефон для связи.</p>
				<br>
				<p><b>Если Вы хотите изготовить КОПИЮ (дубликат) печати по оттиску </b> – <a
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
					<legend>Форма заказа на изготовление стандартных печатей</legend>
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
							<div class="imp_tabs tab_active">Печать ООО</div>
							<div class="imp_tabs">Печать ИП</div>
							<div class="imp_tabs">Для Документов</div>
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
							],
							[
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
						$imp = [
							[
								"name" => "Создание макета по Вашим требованиям",
								"price" => '1550 р.', "data-price" => 'data-price0="1550" data-price1="2050" data-price2="2550"',
								"image" => "dizain.jpg",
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
								"price" => '650 р.', "data-price" => 'data-price0="650" data-price1="950" data-price2="1250"',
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
		<section>
			<div class="longread" id="text_for_bottom">
				<!-- Start text -->
				<h2>Новая печать</h2>
				<p>
					Компания «Печать за час» может в короткие сроки изготовить новую печать и оснастку к
					ней. Берем в работу заказы любой сложности. Первоначально, чтобы осуществить заказ на
					изготовление печати для организации, необходимо выбрать дизайн. Существует два пути:
				<ul>
					<li>Выбрать эскиз из тех, что размещены в каталоге на нашем сайте.
					</li>
					<li>Разработать свой собственный индивидуальный дизайн.</li>
				</ul>
				Для того, чтобы заказать оригинальную печать для вашей организации, необходимо указать такие
				данные: название организации, форма, код и адрес. Дополнительно можно добавить следующую
				информацию:
				<ul>
					<li>Логотип организации
					</li>
					<li>Контактные данные, например, номер телефона или электронная почта</li>
					<li>Пометки. В случае использования для различных подразделений</li>
				</ul>
				<p>
					Любая новая печать имеет элементы защиты, так как это обязательная мера безопасности.
					Можно изготовить таких несколько.
				</p>
				<h2>Изготовление и эксплуатация новой печати
				</h2>
				<p>У нас современное оборудование для изготовления печатей, благодаря которому они могут
					длительное время подвергаться эксплуатации без каких-либо видимых изменений. Свою работу
					мы выполняем быстро и качественно, относимся ответственно к каждому заказу. </p>
				<p>Готовую печать доставляем по указанному адресу в пределах Москвы и Подмосковья. Как
					только вы получаете печать, можете начинать её использовать. </p>
				<h2>Для чего нужна новая печать организациям?</h2>
				<p>Все официальные документы, для придания им юридических возможностей, необходимо
					закреплять печатью. Существует определенный перечень бумаг в документообороте компании,
					которые не обходятся без печати организации. Особенно это касается различных договоров и
					финансовой документации. Есть организации, которые требуют в обязательном порядке
					предоставление образца печати на ряду с подписью должностного лица. Именно поэтому, в
					начале своей деятельности каждая организация нуждается в изготовлении новой печати.
				</p>
				<h2>Разновидности новой печати
				</h2>
				<p>Печать организации условно можно поделить на два вида по степени важности.
				<ul>
					<li>Печати главные. Они имеют круглую форму, клише содержит в себе информацию о
						государственной символике. Это печать, которой заверяется большинство документов,
						она является подтверждением их подлинности.
					</li>
					<li>Печати дополнительные. Они служат для использования в различных подразделениях,
						также имеют круглую форму.
					</li>
				</ul>
				<p>При заказе печати, вы можете подобрать подходящий вам тип конструкции, чаще всего отдают
					предпочтение автоматической оснастке и круглому клише. Такая печать удобна в
					использовании и не доставляет затруднений. Встроенный пружинный механизм значительно
					упрощает её использование. При создании заявки на изготовление обязательно согласовывают
					все детали, уточняют размеры и форму. </p>
				<h3>Заказать новую печать у нас</h3>
				<p>У нас работают в команде специалисты с многолетним опытом в данной сфере. За годы работы
					изучили множество нюансов и можем оказать толковую консультацию. Все печати имеют
					уникальный дизайн, вы можете быть уверены в этом. Благодаря использованию современного
					оборудования, мы можем создать изделие, в котором отсутствуют недостатки. Формируем
					клише из высококачественной резины, что способствует длительному сроку эксплуатации без
					деформации и изнашивания. </p>
				<p>Печать организации вы можете заказать, продумав элементы защиты, которые в будущем
					обезопасят вашу организацию от возможного изготовления подделки. Мы можем предложить вам
					множество наработок, создать уникальные уровни защиты, чтобы ваша печать всегда
					оставалась индивидуальной. Прежде, чем доставить вам готовую печать, мы обязательно
					убеждаемся в её работоспособности и отсутствии дефектов, проводя тестирование. В случае
					обнаружения малейшего недостатка, её тут же переделают на новую. Нам важно, предоставить
					вам качественную продукцию, которая за долгие годы эксплуатации будет сохранять свои
					отменные возможности.
				</p>
				<p>Заказывая изготовление новой печати для вашей организации в «Печать за час», вы выбираете
					качество и надежность. Доступные цены и короткие сроки изготовления, а также доставка по
					Москве и Подмосковью – все для вашего комфорта.
				</p>
				<!-- End text-->
			</div>
			<div class="gradient_for_bottom_text" id="gradient_for_bottom"></div>
			<div id="readmore">Читать далее</div>
		</section>
	</article>
</main>
<? include_once('../php-templates/footer.php') ?>
</body>
</html>
