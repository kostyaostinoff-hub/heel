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
				<h1 class="title">Печати и штампы для детей</h1>
				<p>
					В компании "Печать за час" Вы можете заказать <b>изготовление детских печатей и штампов</b>. Печать можно изготовить как по нашему макету, так и по любому макету клиента или наброску.
					<b>Изготовление детских печатей</b> или штампа занимает от 20 мин. с доставкой по Москве.</p>
				<p>Если Вы хотите изготовить печать по оттиску – <a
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
					<legend>Форма заказа на изготовление детской печати </legend>
					<fieldset>
						<legend>Выберите время изготовления:</legend>
						<table class="main_table t_align_center table_no_border">
							<tbody>
							<tr>
								<? include_once('../php-templates/form/time_to_make_table.php') ?>
							</tr>
							<tr class="maincolor_text">
								<td><s>500 р.</s></td>
								<td><s>950 р.</s></td>
								<td><s>1100 р.</s></td>
							</tr>
							<tr class="highlighted_text">
								<td>350 р.</td>
								<td>650 р.</td>
								<td>950 р.</td>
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
						$imp = [
							/*[
								"name" => "Макет клиента",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "../client_layout.png",
								"alt" => "Макет, отправленный клиентом",
							],*/
							[
								"name" => "Печать Детская №1",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_1.jpg",
								"alt" => "Макет Печать Детская-1",

							],
							[
								"name" => "Печать Детская №2",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_2.jpg",
								"alt" => "Макет Печать Детская-2",

							],
							[
								"name" => "Печать Детская №3",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_3.jpg",
								"alt" => "Макет Печать Детская-3",

							],
							[
								"name" => "Печать Детская №4",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_4.jpg",
								"alt" => "Макет Печать Детская-4",

							],
							[
								"name" => "Печать Детская №5",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_5.jpg",
								"alt" => "Макет Печать Детская-5",

							],
							[
								"name" => "Печать Детская №6",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_6.jpg",
								"alt" => "Макет Печать Детская-6",

							],
							[
								"name" => "Печать Детская №7",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_7.jpg",
								"alt" => "Макет Печать Детская-7",

							],
							[
								"name" => "Печать Детская №8",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_8.jpg",
								"alt" => "Макет Печать Детская-8",

							],
							[
								"name" => "Печать Детская №9",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_9.jpg",
								"alt" => "Макет Печать Детская-9",

							],
							[
								"name" => "Печать Детская №10",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_10.jpg",
								"alt" => "Печать Детская-10",

							],
							[
								"name" => "Печать Детская №11",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_11.jpg",
								"alt" => "Макет Печать Детская-11",

							],
							[
								"name" => "Печать Детская №12",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_12.jpg",
								"alt" => "Макет Печать Детская-12",

							],
							[
								"name" => "Печать Детская №13",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_13.jpg",
								"alt" => "Макет Печать Детская-13",

							],
							[
								"name" => "Печать Детская №14",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_14.jpg",
								"alt" => "Макет Печать Детская-14",

							],
							[
								"name" => "Печать Детская №15",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_15.jpg",
								"alt" => "Макет Печать Детская-15",

							],
							[
								"name" => "Печать Детская №16",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_16.jpg",
								"alt" => "Макет Печать Детская-16",

							],
							[
								"name" => "Печать Детская №17",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_17.jpg",
								"alt" => "Макет Печать Детская-17",

							],
							[
								"name" => "Печать Детская №18",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_18.jpg",
								"alt" => "Макет Печать Детская-18",

							],
							[
								"name" => "Печать Детская №19",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_19_d30.jpg",
								"alt" => "Макет Печать Детская-19",

							],
							[
								"name" => "Печать Детская №20",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_20_d30.jpg",
								"alt" => "Макет Печать Детская-20",

							],
							[
								"name" => "Печать Детская №21",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_21_d30.jpg",
								"alt" => "Макет Печать Детская-21",

							],
							[
								"name" => "Печать Детская №22",
								"price" => '350 р.', "data-price" => 'data-price0="350" data-price1="650" data-price2="950"',
								"image" => "detskaya_pechat_22_d30.jpg",
								"alt" => "Макет Печать Детская-22",

							],
						];
						?>
						<div class="item_container imprint_container">
							<? outputItem('imprint', $imp, '/media/img/stamps/pechat/detskaya/') ?>
						</div>
					</fieldset>
					<fieldset>
						<legend>Выберите оснастку</legend>
						<div class="tabs_cont">
							<div class="osn_tabs tab_active">Автоматические оснастки</div>
							<div class="osn_tabs">Карманные оснастки</div>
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
								'shiny_printer_r-532',
								'colop_printer_r30',
								'colop_printer_r30_box',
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
								'colop_mouse_r30',
								'colop_pocket_r30',
								'crym_30',
								'tech_30'
							];
							outputItem('osnastka', $pocket);
							?>
						</div>
						<div class="item_container osnastka_container" style="display:none;">
							<?
							$metal = [
								'standart30',
								'without'
							];
							outputItem('osnastka', $metal);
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
					<fieldset>
						<legend>Данные для изготовления печати</legend>
						
						<div class="input_longtext">
							<label for="additional_data">Дополнительные реквизиты (при необходимости)</label>
							<textarea name="additional_data" id="additional_data" rows="4"></textarea>
						</div>

						<? include_once('../php-templates/form/files.php') ?>
					</fieldset>
					<? include_once('../php-templates/form/pay_and_delivery.php') ?>
				</fieldset>

			</form>
			<script>
				assignTabsTheirBlocks('osn_tabs', 'osnastka_container', 'tab_active');
			</script>
		</section>
		<section>
			<div class="longread" id="text_for_bottom">
				<!-- Start text -->
				<h2>Печать врача</h2>
				<p>Печать врача является необходимой в медицинской сфере. Данный вид печати используется врачами в частных медицинских центрах, или государственных учреждениях. Зачастую на клише может быть нанесена символика, которая имеет отношение к медицине. Как правило, для медицинских учреждений применяют несколько видов печатей. Мы занимаемся изготовлением печати врача в соответствии с государственными стандартами. Также, изготавливаем печати, которыми владеет определенный специалист, например, окулист или терапевт. Обычно на них обозначают такую информацию:
				</p>
				<ul>
					<li>Фамилия и инициалы врача.
					</li>
					<li>Его специализация.</li>
				</ul>
				<h3>Особенности печати врача</h3>
				<p>Как правило, печать врача имеет текст более крупного шрифта, чем обычные. Это необходимо с целью того, чтобы надпись смог увидеть человек, у которого есть проблемы со зрением. Чтобы сэкономить место, всю остальную информацию размещают по кругу. Рубленный шрифт, значительно продлит срок эксплуатации продукции.</p>
				<p>Большинство современных врачей отдают предпочтение нанесению своего личного логотипа на печать. Обычно это большие организации, которые могут себе это позволить. Медицинские учреждения также заказывают печать врача, её применение разрешается для некоторых документов.
				</p>
				<p>Начинающий практику врач, обязательно должен заказать свою личную печать для того, чтобы была возможность выписывать пациентам рецепты. Медицинские учреждения государственного характера заказывают изготовление печатей, производство которых строго в соответствии с требованиями ГОСТ. На сегодняшний день, каждое медицинское учреждение имеет в своем распоряжении печати для заверения документов.
				</p>
				<h3>Какую выбрать печать?</h3>
				<p>К печати врача предъявляют особый список требований, на который не влияет критерий того, что это личная медицинская печать или для медицинского учреждения. В нашей компании «Печать за час» изготавливают продукцию, которая полностью соответствует всем требованиям. Используя современное оборудование, возможно нанесение растровой сетки, которая является мерой безопасности. Такую печать невозможно подделать. Также, например, печать психотерапевта может иметь свои специфические и индивидуальные мелкие изображения.</p>
				<h3>Механизм печати</h3>
				<p>Личная печать врача может быть с автоматической оснасткой или с полуавтоматической. Как правило, большинство выбирает полуавтомат. Плюс таких печатей в том, что в кармане они занимают мало места, что для врача очень важно. Каждый работник медицинской сферы несет персональную ответственность за документы, которые заверил. Дополнительно к оттиску медицинского учреждения иногда применяют еще и личный штамп.
				</p>
				<p>У нас вы можете заказать изготовление печати врача. Для этого необходимо заполнить простую форму заявки, или обратиться к нашему менеджеру по телефону. Выберите понравившийся вам эскиз из уже имеющихся или можно разработать индивидуальный дизайн. Печать, изготовленная у нас, прослужит долгие годы, так как отличается своим отменным качеством материала. Мы используем резину, которую заказываем у проверенных поставщиков. Также, в работе применяем прочный материал для изготовления оснастки.
				</p>
				<h3>Уровни защиты
				</h3>
				<p>Чтобы избежать подделки, важно заказывать штемпельную продукцию с высоким уровнем защиты, особенно, когда это касается медицинских печатей. Многие используют дополнительные изображения на оттисках, или специально разработанные шрифты. У врачей в качестве рисунка на оттиске часто можно встретить переплетенную змею и чашу. Некоторые считают, что дополнительный рисунок на оттиске говорит об имидже и добавляет солидности.
				</p>
				<h4>Использование печати врача
				</h4>
				<p>На сегодняшний день ни одна врачебная практика не проходит без использования печати или штампа. С их помощью заверяют и подтверждают свою ответственность за выписанные лекарственные препараты пациентам. Существует два типа печатей: личная врача или печать медицинского учреждения.
				</p>
				<p>Мы изготавливаем все виды печатей, согласно вашим требованиям. Гарантируем качество и короткие сроки выполнения работы. Предлагаем услугу доставки по Москве и Подмосковью. Прежде, чем отдать вам печать, обязательно проверяем её на отсутствие дефектов.</p>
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
