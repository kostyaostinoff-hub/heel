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
				<h1 class="title">Изготовление печатей с Защитой</h1>
				<p>Изготовление печатей и штампов с защитой Печати и штампы организаций могут и должны быть обеспечены дополнительными элементами защиты, которые не позволят мошенникам подделывать документы, выдавая их за оригиналы.</p>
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
					<legend>Форма заказа на изготовление печатей с Защитой</legend>
					<fieldset>
						<legend>Выберите время изготовления:</legend>
						<table class="main_table t_align_center table_no_border">
							<tbody>
							<tr>
								<? include_once('../php-templates/form/time_to_make_table.php') ?>
							</tr>
							<tr class="maincolor_text">
								<td><s>550 р.</s></td>
								<td><s>850 р.</s></td>
								<td><s>1150 р.</s></td>
							</tr>
							<tr class="highlighted_text">
								<td>350 р.</td>
								<td>650 р.</td>
								<td>950 р.</td>
							</tr>
							<tr>
								<td colspan="3">Цена указана за самую простую печать с защитой, окончательная стоимость согласовывается с менеджером при подтверждении заказа</td>
							</tr>
							</tbody>
						</table>
					</fieldset>
					<fieldset>
						<legend>Варианты защиты, каждый можно использовать как дополнительный, в сочетании к другим</legend>
						<div class="tabs_cont">
							<div class="imp_tabs tab_active">Защита "Контролер"</div>
							<div class="imp_tabs">Защита "УФ краска" (БЕЗЦВЕТНАЯ)</div>
							<div class="imp_tabs">Защита "Многоцветная"</div>
							<div class="imp_tabs">Защита "Гильоширная сетка"</div>
							<div class="imp_tabs">Защита "MOIRIGHT" (ХИТ ПРОДАЖ!!!)</div>

						</div>
						<? include_once('../php-templates/form/outputItems.php');
						$imp_1 = [
							[
								"name" => "Создание макета по Вашим требованиям",
								"price" => '1150 р.', "data-price" => 'data-price0="1150" data-price1="1650" data-price2="2150"',
								"image" => "dizain.jpg",
								"alt" => "Индивидуальный дизайн",
							],
							[
								"name" => "Стандартная Печать ИП №1",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip1.png",
								"alt" => "Макет ИП-1",
							],
							[
								"name" => "Стандартная Печать ИП №2",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip2.png",
								"alt" => "Макет ИП-2",
							],
							[
								"name" => "Стандартная Печать ИП №3",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip3.png",
								"alt" => "Макет ИП-3",
							],
							[
								"name" => "Стандартная Печать ИП №4",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip4.png",
								"alt" => "Макет ИП-4",
							],
							[
								"name" => "Стандартная Печать ИП №5",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip5.png",
								"alt" => "Макет ИП-5",
							],
							[
								"name" => "Стандартная Печать ИП №6",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip6.png",
								"alt" => "Макет ИП-6",

							],
							[
								"name" => "Стандартная Печать ИП №7",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip7.png",
								"alt" => "Макет ИП-7",
							],
							[
								"name" => "Стандартная Печать ИП №8",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip8.png",
								"alt" => "Макет ИП-8",
							],
							[
								"name" => "Стандартная Печать ИП №9",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip9.png",
								"alt" => "Макет ИП-9",
							],
							[
								"name" => "Стандартная Печать ИП №10",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip10.png",
								"alt" => "Макет ИП-10",
							],
							[
								"name" => "Стандартная Печать ИП №11",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip11.png",
								"alt" => "Макет ИП-11",
							],
							[
								"name" => "Стандартная Печать ИП №12",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip12.png",
								"alt" => "Макет ИП-12",
							],
							[
								"name" => "Стандартная Печать ИП №13",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip13.png",
								"alt" => "Макет ИП-13",
							],
							[
								"name" => "Стандартная Печать ИП №14",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip14.png",
								"alt" => "Макет ИП-14",
							],
							[
								"name" => "Стандартная Печать ИП №15",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip15.png",
								"alt" => "Макет ИП-15",
							],
							[
								"name" => "Стандартная Печать ИП №16",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip16.png",
								"alt" => "Макет ИП-16",
							],
							[
								"name" => "Стандартная Печать ИП №17",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip17.png",
								"alt" => "Макет ИП-17",
							],
							[
								"name" => "Стандартная Печать ИП №18",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip18.png",
								"alt" => "Макет ИП-18",
							],
							[
								"name" => "Стандартная Печать ИП №19",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip19.png",
								"alt" => "Макет ИП-19",
							],
							[
								"name" => "Стандартная Печать ИП №20",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip20.png",
								"alt" => "Макет ИП-20",
							],
							[
								"name" => "Стандартная Печать ИП №21",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip21.png",
								"alt" => "Макет ИП-21",
							],
							[
								"name" => "Стандартная Печать ИП №22",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip22.png",
								"alt" => "Макет ИП-22",
							],
							[
								"name" => "Стандартная Печать ИП №23",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip23.png",
								"alt" => "Макет ИП-23",
							],
							[
								"name" => "Стандартная Печать ИП №24",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "ip24.png",
								"alt" => "Макет ИП-24",
							],
							[
								"name" => "Оригинальная печать ИП №25",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip25.jpg",
								"alt" => "Макет ИП-25",
							],
							[
								"name" => "Оригинальная печать ИП №26",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip26.jpg",
								"alt" => "Макет ИП-26",
							],
							[
								"name" => "Оригинальная печать ИП №27",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip27.jpg",
								"alt" => "Макет ИП-27",

							],
							[
								"name" => "Оригинальная печать ИП №28",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip28.jpg",
								"alt" => "Макет ИП-28",
							],
							[
								"name" => "Оригинальная печать ИП №29",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip29.jpg",
								"alt" => "Макет ИП-29",
							],
							[
								"name" => "Оригинальная печать ИП №30",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip30.jpg",
								"alt" => "Макет ИП-30",
							],
							[
								"name" => "Оригинальная печать ИП №31",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip31.jpg",
								"alt" => "Макет ИП-31",
							],
							[
								"name" => "Оригинальная печать ИП №32",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip32.jpg",
								"alt" => "Макет ИП-32",
							],
							[
								"name" => "Оригинальная печать ИП №33",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip33.jpg",
								"alt" => "Макет ИП-33",
							],
							[
								"name" => "Оригинальная печать ИП №34",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip34.jpg",
								"alt" => "Макет ИП-34",
							],
							[
								"name" => "Оригинальная печать ИП №35",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip35.jpg",
								"alt" => "Макет ИП-35",
							],
							[
								"name" => "Оригинальная печать ИП №36",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip36.jpg",
								"alt" => "Макет ИП-36",
							],
							[
								"name" => "Оригинальная печать ИП №37",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip37.jpg",
								"alt" => "Макет ИП-37",
							],
							[
								"name" => "Оригинальная печать ИП №38",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip38.jpg",
								"alt" => "Макет ИП-38",
							],
							[
								"name" => "Оригинальная печать ИП №39",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip39.jpg",
								"alt" => "Макет ИП-39",
							],
							[
								"name" => "Оригинальная печать ИП №40",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip40.jpg",
								"alt" => "Макет ИП-40",
							],
							[
								"name" => "Оригинальная печать ИП №41",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip41.jpg",
								"alt" => "Макет ИП-41",
							],
							[
								"name" => "Оригинальная печать ИП №42",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip42.jpg",
								"alt" => "Макет ИП-42",
							],
							[
								"name" => "Оригинальная печать ИП №43",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip43.jpg",
								"alt" => "Макет ИП-43",
							],
							[
								"name" => "Оригинальная печать ИП №44",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip44.jpg",
								"alt" => "Макет ИП-44",
							],
							[
								"name" => "Оригинальная печать ИП №45",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip45.jpg",
								"alt" => "Макет ИП-45",
							],
							[
								"name" => "Оригинальная печать ИП №46",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "ip46.jpg",
								"alt" => "Макет ИП-46",
							]
						];
						$imp = [
							[
								"name" => "Создание макета по Вашим требованиям",
								"price" => '1150 р.', "data-price" => 'data-price0="1150" data-price1="1650" data-price2="2150"',
								"image" => "dizain.jpg",
							],							
							[
								"name" => "Стандартная печать ООО №1",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o1.png",
								"alt" => "Макет ООО-1",

							],
							[
								"name" => "Стандартная печать ООО №2",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o2.png",
								"alt" => "Макет ООО-2",

							],
							[
								"name" => "Стандартная печать ООО №3",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o3.png",
								"alt" => "Макет ООО-3",

							],
							[
								"name" => "Стандартная печать ООО №4",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o4.png",
								"alt" => "Макет ООО-4",

							],
							[
								"name" => "Стандартная печать ООО №5",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o5.png",
								"alt" => "Макет ООО-5",

							],
							[
								"name" => "Стандартная печать ООО №6",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o6.png",
								"alt" => "Макет ООО-6",

							],
							[
								"name" => "Стандартная печать ООО №7",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o7.png",
								"alt" => "Макет ООО-7",

							],
							[
								"name" => "Стандартная печать ООО №8",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o8.png",
								"alt" => "Макет ООО-8",

							],
							[
								"name" => "Стандартная печать ООО №9",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o9.png",
								"alt" => "Макет ООО-9",

							],
							[
								"name" => "Стандартная печать ООО №10",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o10.png",
								"alt" => "Макет ООО-10",

							],
							[
								"name" => "Стандартная печать ООО №11",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o11.png",
								"alt" => "Макет ООО-11",

							],
							[
								"name" => "Стандартная печать ООО №12",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o12.png",
								"alt" => "Макет ООО-12",

							],
							[
								"name" => "Стандартная печать ООО №13",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o13.png",
								"alt" => "Макет ООО-13",

							],
							[
								"name" => "Стандартная печать ООО №14",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o14.png",
								"alt" => "Макет ООО-14",

							],
							[
								"name" => "Стандартная печать ООО №15",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o15.png",
								"alt" => "Макет ООО-15",

							],
							[
								"name" => "Стандартная печать ООО №16",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o16.png",
								"alt" => "Макет ООО-16",

							],
							[
								"name" => "Стандартная печать ООО №17",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o17.png",
								"alt" => "Макет ООО-17",

							],
							[
								"name" => "Стандартная печать ООО №18",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o18.png",
								"alt" => "Макет ООО-18",

							],
							[
								"name" => "Стандартная печать ООО №19",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o19.png",
								"alt" => "Макет ООО-19",

							],
							[
								"name" => "Стандартная печать ООО №20",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o20.png",
								"alt" => "Макет ООО-20",

							],
							[
								"name" => "Стандартная печать ООО №21",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o21.png",
								"alt" => "Макет ООО-21",

							],
							[
								"name" => "Стандартная печать ООО №22",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o22.png",
								"alt" => "Макет ООО-22",

							],
							[
								"name" => "Стандартная печать ООО №23",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o23.png",
								"alt" => "Макет ООО-23",

							],
							[
								"name" => "Стандартная печать ООО №24",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "o24.png",
								"alt" => "Макет ООО-24",
							],
							[
								"name" => "Оригинальная печать ООО №25",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o25.jpg",
								"alt" => "Макет ООО-25",
							],
							[
								"name" => "Оригинальная печать ООО №26",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o26.jpg",
								"alt" => "Макет ООО-26",

							],
							[
								"name" => "Оригинальная печать ООО №27",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o27.jpg",
								"alt" => "Макет ООО-27",

							],
							[
								"name" => "Оригинальная печать ООО №28",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o28.jpg",
								"alt" => "Макет ООО-28",

							],
							[
								"name" => "Оригинальная печать ООО №29",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o29.jpg",
								"alt" => "Макет ООО-29",

							],
							[
								"name" => "Оригинальная печать ООО №30",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o30.jpg",
								"alt" => "Макет ООО-30",

							],
							[
								"name" => "Оригинальная печать ООО №31",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o31.jpg",
								"alt" => "Макет ООО-31",

							],
							[
								"name" => "Оригинальная печать ООО №32",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o32.jpg",
								"alt" => "Макет ООО-32",

							],
							[
								"name" => "Оригинальная печать ООО №33",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o33.jpg",
								"alt" => "Макет ООО-33",

							],
							[
								"name" => "Оригинальная печать ООО №34",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o34.jpg",
								"alt" => "Макет ООО-34",

							],
							[
								"name" => "Оригинальная печать ООО №35",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o35.jpg",
								"alt" => "Макет ООО-35",

							],
							[
								"name" => "Оригинальная печать ООО №36",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o36.jpg",
								"alt" => "Макет ООО-36",

							],
							[
								"name" => "Оригинальная печать ООО №37",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o37.jpg",
								"alt" => "Макет ООО-37",

							],
							[
								"name" => "Оригинальная печать ООО №38",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o38.jpg",
								"alt" => "Макет ООО-38",

							],
							[
								"name" => "Оригинальная печать ООО №39",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o39.jpg",
								"alt" => "Макет ООО-39",

							],
							[
								"name" => "Оригинальная печать ООО №40",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o40.jpg",
								"alt" => "Макет ООО-40",

							],
							[
								"name" => "Оригинальная печать ООО №41",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o41.jpg",
								"alt" => "Макет ООО-41",

							],
							[
								"name" => "Оригинальная печать ООО №42",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o42.jpg",
								"alt" => "Макет ООО-42",

							],
							[
								"name" => "Оригинальная печать ООО №43",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o43.jpg",
								"alt" => "Макет ООО-43",

							],
							[
								"name" => "Оригинальная печать ООО №44",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o44.jpg",
								"alt" => "Макет ООО-44",

							],
							[
								"name" => "Оригинальная печать ООО №45",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o45.jpg",
								"alt" => "Макет ООО-45",

							],
							[
								"name" => "Оригинальная печать ООО №46",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o46.jpg",
								"alt" => "Макет ООО-46",

							],
							[
								"name" => "Оригинальная печать ООО №47",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o47.jpg",
								"alt" => "Макет ООО-47",

							],
							[
								"name" => "Оригинальная печать ООО №48",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o48.jpg",
								"alt" => "Макет ООО-48",
							],
							[
								"name" => "Оригинальная печать ООО №49",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o49.jpg",
								"alt" => "Макет ООО-49",
							],
							[
								"name" => "Оригинальная печать ООО №50",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o50.jpg",
								"alt" => "Макет ООО-50",
							],
							[
								"name" => "Оригинальная печать ООО №51",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
								"image" => "o51.jpg",
								"alt" => "Макет ООО-51",
							]
						];
						$imp_3 = [
							
							[
								"name" => "Печать Самозанятого №1",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "pechat-samozanyatyago-maket-1.jpg",
								"alt" => "Макет печати Самозанятого-1",

							],
							[
								"name" => "Печать Самозанятого №2",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "pechat-samozanyatyago-maket-2.jpg",
								"alt" => "Макет печати Самозанятого-2",

							],
							[
								"name" => "Печать Самозанятого №3",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "pechat-samozanyatyago-maket-3.jpg",
								"alt" => "Макет печати Самозанятого-3",

							],
							[
								"name" => "Печать Самозанятого №4",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "pechat-samozanyatyago-maket-4.jpg",
								"alt" => "Макет печати Самозанятого-4",

							],
							[
								"name" => "Печать Самозанятого №5",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "pechat-samozanyatyago-maket-5.jpg",
								"alt" => "Макет печати Самозанятого-5",

							],
							[
								"name" => "Печать Самозанятого №6",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "pechat-samozanyatyago-maket-6.jpg",
								"alt" => "Макет печати Самозанятого-6",

							],
							[
								"name" => "Печать Самозанятого №7",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "pechat-samozanyatyago-maket-7.jpg",
								"alt" => "Макет печати Самозанятого-7",

							],
							[
								"name" => "Печать Самозанятого №8",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "pechat-samozanyatyago-maket-8.jpg",
								"alt" => "Макет печати Самозанятого-8",

							],
							[
								"name" => "Печать Самозанятого №9",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "pechat-samozanyatyago-maket-9.jpg",
								"alt" => "Макет печати Самозанятого-9",

							],
							[
								"name" => "Печать Самозанятого №10",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "pechat-samozanyatyago-maket-10.jpg",
								"alt" => "Макет печати Самозанятого-10",

							],
							[
								"name" => "Печать Самозанятого №11",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "pechat-samozanyatyago-maket-11.jpg",
								"alt" => "Макет печати Самозанятого-11",

							],
							[
								"name" => "Печать Самозанятого №12",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "pechat-samozanyatyago-maket-12.jpg",
								"alt" => "Макет печати Самозанятого-12",

							],
							[
								"name" => "Печать Самозанятого №13",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "pechat-samozanyatyago-maket-13.jpg",
								"alt" => "Макет печати Самозанятого-13",

							],
							[
								"name" => "Печать Самозанятого №14",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "pechat-samozanyatyago-maket-14.jpg",
								"alt" => "Макет печати Самозанятого-14",

							],
							[
								"name" => "Печать Самозанятого №15",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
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
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "dlya_dokumentov_ooo.jpg",
								"alt" => "Для документов",
							],
							[
								"name" => "Дополнительная печать по оригинальному макету с надписью Для Документов",
								"price" => '550 р.', "data-price" => 'data-price0="550" data-price1="850" data-price2="1150"',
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
				<h2>Печать с Защитой
				</h2>
				<p>Печати и штампы организаций могут и должны быть обеспечены дополнительными элементами защиты, которые не позволят мошенникам подделывать документы, выдавая их за оригиналы. Дело в том, что любой принтер с цветной печатью при сканировании или изготовлении документа способен передать практически точное изображение печати без защиты. Такие возможности грозят некоторым организациям материальными и имиджевыми потерями, а иногда ситуация может настолько выйти из-под контроля, что возможна инициация судебного расследования и, как следствие, реальные сроки наказания.				
				</p>
				<p>Достаточно просмотреть предложения на электронных досках объявлений и агрегаторах услуг, чтобы заметить, какие документы чаще всего подделывают – дипломы, аттестаты, сертификаты, платежные поручения, доверенности, договора и т. п. Все подобные фальсифицированные «изделия» тают в себе угрозу разного масштаба. В нашей компании вы сможете заказать печати для ИП, ООО, ОАО и других организаций с защитой! Что это значит?				
				<h3>Как обеспечить безопасность и исключить подделку печатей и штампов</h3>
				<p>Во избежание неприятных и даже губительных ситуаций необходимо защищаться по максимуму, не только ставя защиту на электронный документооборот и базы данных, но и на бумажные документы. На практике это означает, что наши специалисты будут использовать современные технологии изготовления штампов с защитой, которая не видна обычным глазом, не видна она и принтерам, сканерам, копирам. То есть, ставя такую печать, вы можете быть совершенно уверены, что мошенники не смогут ее подделать.				
				</p>
				<h3>Элементы защиты печати организации – какие они</h3>
				<p>В качестве «защиты» используют графические элементы и пигменты с особыми свойствами. За графику и сложность ее исполнения отвечает точное лазерное оборудование, которое способно реализовать проекты любого уровня сложности как оригинальные, так и типовые. За цвет отвечают пигменты на масляной и водяной основе, ультрафиолетовые чернила.
				</p>
				<p>Элементы защиты печати разнообразны и могут быть представлены в нескольких вариантах, которые заказчик выбирает, исходя из уровня защищенности и стоимости изготовления такого атрибута. Серьезные организации и компании заказывают печати с несколькими уровнями защиты, для чего используют комбинации нескольких доступных вариантов. Прием комбинирования разных приемов защиты позволяет сделать печать максимально уникальной и не подлежащей копированию.
				</p>
				<h3>Виды защита печатей и штампов</h3>
				<p>Всего существует около десятка разнообразных приемов и технологий, которые используют в качестве средств защиты печати. Для понимания того, какими характеристиками обладает тот или иной вариант, приводим краткое описание технологий.
				</p>			
				<ul>
					<li><h3>I-MATRIX, или Q-код</h3> 
					Отличие штампов и печатей, изготовленных в соответствии с данной технологией, состоит в нанесении двухмерного штрих-кода, который несет некий объем информации. Считать и проверить оттиск можно только с помощью сканера. Подделка невозможна в силу высокого уровня защиты штампа и оригинальности заложенной информации. Помимо данных о владельце, такая печать может содержать реквизиты компании.
					</li>
					<li><h3>MOIRIGHT(Печать со скрытым изображением)</h3>Технология предлагает ввести в заблуждение мошенника путем нанесения скрытого изображения, помимо явного. Проверить соответствие печати и ее скрытого изображения можно только с помощью индивидуального или универсального шаблона. Повысить уровень защиты печати может комбинация описываемой технологии с другими – Цербер, Контролер и пр.</li>
					<li><h3>Контролер</h3>Название технологии основано на  применяемом принципе производства печатей с уникальными метками. Такие контрольные метки ставят в разных местах. Как правило, это элементы небольшого размера, а потому для их воспроизведения необходимо оборудование с возможностью нанесения рисунка плотностью 1000 dpi. Заказчику такой печати помимо готового изделия предоставляют опись и контрольный шаблон, по которым можно проверять соответствие печати на документах оригиналу. Для проверки необходима метрическая лупа с подсветкой.
<p>Формы и виды контрольных меток могут варьировать в широком диапазоне и представлять собой дефекты, пропущенные элементы, вырезы, шрифты с отличающейся гарнитурой, микросмещения, растровые точки в разных местах.
</p></li>
					<li><h3>Макраме</h3>Эта техника отличается рисунком, в котором присутствует множество деталей и тонких линий, которые переплетаются, составляя очень сложный для дублирования узор. Такое переплетение у специалистов получило название гильоширная сетка. Только на лазерном оборудовании с высокой разрешающей способностью можно изготовить подобную печать с защитой. Повторению препятствуют недостаточно высокие параметры сканирования и невозможность производства подобных печатей с применением традиционных технологий. Штампы с макраме – это высокий уровень защиты для печатей, следовательно, и для документов ими заверяемых.</li>
					<li><h3>Спецшрифт</h3>По своей сути этот способ состоит в отказе от применения стандартных наборов литер и знаков: специалисты-дизайнеры создают оригинальные шрифты индивидуально для каждого заказчика. Проектирование таких шрифтов осуществляют по специальному алгоритму, который исключает возможность повторения.</li>
					<li><h3>Текстура</h3>Правильнее было бы назвать этот способ заливкой фона, потому что суть его заключается в создании сложного бэкграунда, на который наносят непосредственно текст и логотип организации или компании. Этот фон может представлять собой рисунок или фотографию, может включать разное количество элементов, может быть выполнен равномерной заливкой или с полутонами. Чем больше деталей и полутонов, тем сложнее подделка или вообще невозможна.
<p>Изготовление подобных печатей и штампов с защитой выполняют на лазерном оборудовании с высокой степенью разрешения – около 1000 точек на дюйм. Подобный вариант исполнения иногда называют «ГОСТ 51511-2001», потому что именно этот стандарт описывает высокие требования, предъявляемые к печати.</p></li>
					<li><h3>Хамелеон, или Ультрафиолетовая краска</h3>Для повышения надежности и оригинальности оттиска на бумагах с высокой степенью значимости используют ультрафиолетовые краски, которые практически невидимы обычным глазом, если печать проставлена на бумаге, произведенной без оптического отбеливателя. Для нанесения меток ультрафиолетовой краской предварительно специальным образом обрабатывают штемпельную подушку для  определения места и формы этих элементов.
<p>При сверке оттиска необходимо пользоваться специальным источником света с определенной длиной волны. Излучаемое свечение может быть цветным. Поскольку состав ультрафиолетовых красок позволяет комбинировать их с традиционной штемпельной краской, то получаемый в результате эффект может быть очень интересным: при обычном свете оттиск синего цвета, а при направлении специального источника – цвет может изменяться.</p></li>
					<li><h3>Цербер</h3>Эта технология совмещает гильоширную сетку и применение ультрафиолетовых красок: сетка может быть видна только при облучении лампой с определенной длиной световой волны. Комбинирование сложного тонкого узора и невидимых в обычной ситуации красок максимально повышает уровень защищенности оттиска.
<p>Важно: повысить защиту печатей и штампов до такого уровня можно без изготовления нового атрибута, потому что с помощью лазерного оборудования можно нанести дополнительный узор на предварительно изготовленный штемпель.</p></li>
				</ul>
					<h3>Как заказать печать и штамп организации с защитой?</h3>
				<p>Наша компания предлагает простой вариант взаимодействия - заказать изготовление печати и штампа с защитой, связавшись с менеджером по телефону, почте или через сайт. Менеджер назначит время встречи со специалистом, отвечающим за изготовление макета. Он же поможет определиться с достаточным и необходимым уровнем защиты. Если заказчик выбирает самую высокую степень, которая достижима только при комбинировании различных технологий, то итоговая стоимость будет представлять собой сумму стоимости каждой из примененных технологий.</p>
				</ul>
				<h3>Сроки изготовления</h3>
				<p>Сроки изготовления макета и самой печати зависят от уровня сложности и составляют от одного до нескольких дней.</p>
				<h4>Гарантии
				</h4>
				<p>Если заказчик всерьез обеспокоен вопросами безопасности, то заказ печати с защитой – один из способов оградить себя от мошенничества.				
				</p>
				<p>Компания-изготовитель в нашем лице гарантирует полную конфиденциальность всех деталей относительно исполненного заказа.</p>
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
