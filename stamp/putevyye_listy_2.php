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
				<h1 class="title">Изготовление стандартных штампов</h1>
				<p>Изготовление стандартных штампов по имеющимся у нас макетам.</p>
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
					<legend>Форма заказа на изготовление стандартных штампов</legend>
					<fieldset>
						<legend>Выберите размер штампа</legend>
						<div class="input_radio">
							<input type="radio" name="stamp_size" value="26x10 мм" checked id="stamp_size_1">
							<label for="stamp_size_1">26x10 мм</label>
						</div>
						<div class="input_radio">
							<input type="radio" name="stamp_size" value="38x14 мм" id="stamp_size_2">
							<label for="stamp_size_2">38x14 мм</label>
						</div>
						<div class="input_radio">
							<input type="radio" name="stamp_size" value="45x15 мм" id="stamp_size_2">
							<label for="stamp_size_2">45x15 мм</label>
						</div>
						<div class="input_radio">
							<input type="radio" name="stamp_size" value="55x21 мм" id="stamp_size_2">
							<label for="stamp_size_2">55x21 мм</label>
						</div>
					</fieldset>
					<fieldset>
						<legend>Выберите время изготовления:</legend>
						<table class="main_table t_align_center table_no_border">
							<tbody>
							<tr>
								<?include_once('../php-templates/form/time_to_make_table.php')?>
							</tr>
							<tr class="maincolor_text bold" id="prices_in_table">
								<td>150 р.</td>
								<td>250 р.</td>
								<td>350 р.</td>
							</tr>
							<tr>
								<td colspan="3">Цена указана за клише без оснастки</td>
							</tr>
							</tbody>
						</table>
					</fieldset>
					<fieldset>
						<legend>Выберите количество клише (по нашему или своему макету)</legend>
						<? include_once('../php-templates/form/outputItems.php');
						$imp = [//"data-price" => 'data-price0="150" data-price1="250" data-price2="350"', 
							/*[
								"name" => "Макет клиента",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "../client_layout_stamp.png?date=20200212"
							],*/
							[
								"name" => "Штамп Срочно №1",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "1.jpg"
							],
							[
								"name" => "Штамп Оплачено  №2",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "2.jpg"
							],
							[
								"name" => "Штамп Погашено №3",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "3.jpg"
							],
							[
								"name" => "Штамп Отказано №4",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "4.jpg"
							],
							[
								"name" => "Штамп Получено №5",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "5.jpg"
							],
							[
								"name" => "Штамп Выполнено №6",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "6.jpg"
							],
							[
								"name" => "Штамп Заказное №7",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "7.jpg"
							],
							[
								"name" => "Штамп Аннулирован №8",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "8.jpg"
							],
							[
								"name" => "Штамп Доплата №9",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "9.jpg"
							],
							[
								"name" => "Штамп Сборная №10",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "10.jpg"
							],
							[
								"name" => "Штамп Секретно №11",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "11.jpg"
							],
							[
								"name" => "Штамп Ветхие №12",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "12.jpg"
							],
							[
								"name" => "Штамп Справочный №13",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "13.jpg"
							],
							[
								"name" => "Штамп На подпись №14",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "14.jpg"
							],
							[
								"name" => "Штамп Неплатежные  №15",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "15.jpg"
							],
							[
								"name" => "Штамп Приложение  №16",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "16.jpg"
							],
							[
								"name" => "Штамп Выезд разрешен №17",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "17.jpg"
							],
							[
								"name" => "Штамп Входящий номер №18",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "18.jpg"
							],
							[
								"name" => "Штамп Исходяший номер  №19",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "19.jpg"
							],
							[
								"name" => "Штамп Экземпляр сотрудника №20",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "20.jpg"
							],
							[
								"name" => "Штамп Экземпляр организации №21",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "21.jpg"
							],
							[
								"name" => "Штамп Вернуть экземпляр поставщику №22",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "22.jpg"
							],
							[
								"name" => "Штамп Исходяший номер  №23",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "23.jpg"
							],
							[
								"name" => "Штамп Отгрузку разрешаю №24",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "24.jpg"
							],
							[
								"name" => "Штамп Склад номер №25",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "25.jpg"
							],
							[
								"name" => "Штамп Работы выполнены в полном объеме №26",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "26.jpg"
							],
							[
								"name" => "Штамп Приложение к акту №27",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "27.jpg"
							],
							[
								"name" => "Штамп Платежи проверены №28",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "28.jpg"
							],
							[
								"name" => "Штамп Всего скреплено и пронумеровано №29",
								"price" => '150 р.', "data-price" => 'data-price0="150" data-price1="250" data-price2="350"',
								"image" => "29.jpg"
							]
						];
						?>
						<div class="item_container imprint_container">
							<? outputItem('imprint', $imp, '/media/img/stamps/stamp/new_stamp/') ?>
						</div>
					</fieldset>
					<fieldset>
						<legend>Выберите оснастку</legend>
						<div class="item_container osnastka_container">
							<?
							$auto = [
								'colop_printer_c10',
								'standart_stamp_1',
								'stamp_without',
							];
							outputItem('osnastka', $auto);
							?>
						</div>
						<div class="item_container osnastka_container" style="display:none;">
							<?
							$pocket = [
								'colop_printer_c20',
								'standart_stamp_2',
								'stamp_without',
							];
							outputItem('osnastka', $pocket);
							?>
						</div>
					</fieldset>
					<? include_once('../php-templates/form/pay_and_delivery.php') ?>
				</fieldset>

			</form>
		</section>
		<section>
			<div class="longread" id="text_for_bottom">
				<!-- Start text -->
				<h2>Стандартный штамп</h2>
				<p>Стандартные штампы – это продукция с уже готовыми словами, которые наиболее часто используются в делопроизводстве или бухгалтерском деле. Они имеют автоматическую или стандартную оснастку и значительно упрощают работу. Лазерным способом на резину наносится гравировка. Клише может иметь по периметру рамку, и также, может быть без неё. Стандартные штампы практичны в использовании для работы с бухгалтерскими бумагами или на складе.
				</p>
				<p>Стандартный штамп можно укомплектовать специальной сменной подушкой, которая уже заправлена синей краской. Мы предлагаем заказать изготовление штампов по доступной цене из качественного материала. </p>
				<h3>Использование стандартного штампа</h3>
				<p>Стандартные штемпельные изделия предлагаются в большом разнообразии. Основное их назначение – автоматизировать документооборот. На клише размещается информация, которая может быть применима к большей части предприятий и организаций. Например, штамп со словом «Оплачено», «Погашено» и другие универсальные фразы. Мы предлагаем в Москве заказать изготовление стандартного штампа в «Печать за час» по доступной цене. Изготавливаем продукцию в течение 20 минут – это срочный заказ. Наиболее популярны штампы со словами «Срочно», «Исх. №___» и другие, которые вы также можете у нас заказать.
				</p>
				<p>Стандартный штамп – это необходимость для работы с входящей и исходящей документацией. Его оттиски помогают ускорить процесс работы, а также, значительно облегчить. Именно поэтому большая часть предприятий обязательно приобретает данный атрибут для деловода.
				</p>
				<h3>Преимущества стандартных штампов нашего изготовления
				</h3>
				<p>Компания «Печать за час» предлагает изготовление стандартных штампов, широкий ассортимент вариантов представлен в каталоге, также возможно использование вашего макета. Наши изделия обладают удобной оснасткой, благодаря чему, использовать их еще комфортней.
				</p>
				<p>Наши преимущества:
				</p>
				<ul>
					<li>большой выбор различных стандартных надписей на клише;</li>
					<li>четкость линий оттиска;
					</li>
					<li>надежность материала из которого выполнена оснастка;
					</li>
					<li>практичность использования.</li>
				</ul>
				<h3>Сферы применения стандартного штампа</h3>
				<p>Используют стандартный штамп чтобы оставить сообщение или примечание. Среди классических можно выделить такие области использования:
				</p>
				<ul>
					<li>На складе – «Срочно», «Получено», «Отгружено», «Склад 1».
					</li>
					<li>В архиве – «Конфиденциально».
					</li>
					<li>Для бухгалтерии – «Принято», «Выдано».
					</li>
					<li>Для деловода – «Вх. №___», «Исх. №___».</li>
				</ul>
				<p>Если вам необходимо изготовление индивидуальной надписи, это также является возможным. Выбираете макет клиента и с вами свяжется менеджер для уточнения деталей. Изготовление будет таким же качественным, как и уже готовые варианты.
				</p>
				<p>Применение стандартного штампа в деятельности вашей организации или предприятия значительно упростит ведение делопроизводства и уменьшит время, которое тратится на оформление одинаковых документов.
				</p>
				<p>Также, стандартные штампы используют при маркировке изделий, что в разы ускоряет процесс работы, особенно это касается складов и почтовых отделений.
				</p>
				<h4>Основные характеристики стандартных штампов
				</h4>
				<p>Это атрибут, который пользуется спросом среди руководителей крупного и среднего бизнеса. Продукция, которая применима практически в любой организации. Основные преимущества в том, что стандартный штамп простой, универсальный, удобный и доступный.
				</p>
				<p>Купить стандартный штамп в Москве или Подмосковье можно в «Печать за час». Мы изготовим его в указанные сроки и доставим по оговоренному адресу. Это покупка, которая решит многие задачи, требующие автоматизации. С таким штампом больше не придется от руки постоянно писать одну и ту же фразу, чем нагружать себя и увеличивать время работы. Одно простое нажатие, и оттиск с необходимым текстом будет перенесен на бумагу. К тому же, везде будет одинаково и аккуратно.
				</p>
				<p>Прежде чем заказывать изготовление стандартного штампа, необходимо определится со словами, которые должны быть нанесены, а также подобрать шрифт и размер.
				</p>
				<p>Для заказа обратитесь по телефону, который указан на сайте, и наши менеджеры помогут в оформлении.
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