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
				<h1 class="title">Изготовление штампов для путевых листов</h1>
				<p>Изготовление штампов для путевых листов по имеющимся у нас макетам согласно Приказу Министерства транспорта Российской Федерации №368 от 11 сентября 2020г. , который вводит новые Обязательные реквизиты и порядок.</p>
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
					<legend>Форма заказа на изготовление штампов для путевых листов</legend>
                    <fieldset>
                        <legend>Выберите размер штампа</legend>
                        <div class="input_radio">
                            <input type="radio" name="stamp_size_putevoy" value="17x46 мм" checked id="stamp_size_1">
                            <label for="stamp_size_1">17x46 мм</label>
                        </div>
                        <div class="input_radio">
                            <input type="radio" name="stamp_size_putevoy" value="21x57 мм" id="stamp_size_2">
                            <label for="stamp_size_2">21x57 мм</label>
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
                            <div class="imp_tabs tab_active">Макеты 21 г.</div>
                            <div class="imp_tabs">Макеты 20 г.</div>
                        </div>
						<? include_once('../php-templates/form/outputItems.php');
                        $imp = [//"data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                           /* [
                                "name" => "Макет клиента",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "../client_layout_stamp.png?date=20200212"
                            ],*/
                            [
                                "name" => "Штамп Технически исправен №1",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "/putevoy_list_1.png"
                            ],
                            [
                                "name" => "Штамп Медосмотр пройден №2",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "putevoy_list_2.png"
                            ],
                            [
                                "name" => "Штамп Прошел предрейсовый медицинский осмотр №3",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "putevoy_list_3.png"
                            ],
                            [
                                "name" => "Штамп Предрейсовый технический  осмотр прошел №4",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "putevoy_list_4.png"
                            ],
                            [
                                "name" => "Штамп Механиком проверено №5",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "putevoy_list_5.png"
                            ],
                            [
                                "name" => "Штамп Выезд разрешен №6",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "putevoy_list_6.png"
                            ],
                            [
                                "name" => "Штамп Технически исправен №7",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "putevoy_list_7.png"
                            ],
                            [
                                "name" => "Штамп Медосмотр пройден №8",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "putevoy_list_8.png"
                            ],
                            [
                                "name" => "Штамп Прошел предрейсовый медицинский осмотр №9",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "putevoy_list_9.png"
                            ],
                            [
                                "name" => "Штамп Предрейсовый технический  осмотр прошел №10",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "putevoy_list_10.png"
                            ],
                            [
                                "name" => "Штамп Механиком проверено №11",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "putevoy_list_11.png"
                            ],
                            [
                                "name" => "Штамп Выезд разрешен №12",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "putevoy_list_12.png"
                            ]
                        ];

                        $imp_21x57 = [//"data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                            /*[
                                "name" => "Макет клиента",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "../client_layout_stamp.png?date=20200212"
                            ],*/
                            [
                                "name" => "Штамп Предрейсовый медосмотр прошел №1 (макет 21 года)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "21x57/med1.png?1"
                            ],
                            [
                                "name" => "Штамп Предрейсовый медосмотр прошел №2 (макет 21 года)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "21x57/med2.png?1"
                            ],
                            [
                                "name" => "Штамп Предрейсовый медосмотр прошел №3 (макет 21 года)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "21x57/med3.png?1"
                            ],
                            [
                                "name" => "Штамп Предрейсовый медосмотр прошел №4 (макет 21 года)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "21x57/med4.png?1"
                            ],
                            [
                                "name" => "Штамп Послерейсовый медосмотр прошел №5 (макет 21 года)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "21x57/pmed1.png?1"
                            ],
                            [
                                "name" => "Штамп Послерейсовый медосмотр прошел №6 (макет 21 года)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "21x57/pmed2.png?1"
                            ],
                            [
                                "name" => "Штамп Предрейсовый контроль прошел №7 (макет 21 года)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "21x57/teh1.png?1"
                            ],
                            [
                                "name" => "Штамп Предрейсовый контроль прошел №8 (макет 21 года)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "21x57/teh2.png?1"
                            ],
                            [
                                "name" => "Штамп Выпуск на линию разрешен №9 (макет 21 года)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "21x57/teh3.png?1"
                            ],
                            [
                                "name" => "Штамп Выпуск на линию разрешен №10 (макет 21 года)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "21x57/teh4.png?1"
                            ],
                            [
                                "name" => "Штамп Автомобиль технически исправен №11 (макет 21 года)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "21x57/teh5.png?1"
                            ],
                            [
                                "name" => "Штамп Контроль тех состояния, возврат с линии №12 (макет 21 года)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "21x57/vteh1.png?1"
                            ],
                        ];

                        $imp_17x46 = [//"data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                            /*[
                                "name" => "Макет клиента",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "../client_layout_stamp.png?date=20200212"
                            ],*/
                            [
                                "name" => "Штамп Прошел предрейсовый медосмотр №1 (макет 21 г.)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "17x46/med1.png"
                            ],
                            [
                                "name" => "Штамп Прошел предрейсовый медосмотр №2 (макет 21 г.)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "17x46/med2.png"
                            ],
                            [
                                "name" => "Штамп Прошел предрейсовый медосмотр №3 (макет 21 г.)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "17x46/med3.png"
                            ],
                            [
                                "name" => "Штамп Прошел предрейсовый медосмотр №4 (макет 21 г.)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "17x46/med4.png"
                            ],
                            [
                                "name" => "Штамп Прошел послерейсовый медосмотр №5 (макет 21 г.)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "17x46/pmed1.png"
                            ],
                            [
                                "name" => "Штамп Прошел послерейсовый медосмотр №6 (макет 21 г.)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "17x46/pmed2.png"
                            ],
                            [
                                "name" => "Штамп Прошел предрейсовый контроль техсостояния №7 (макет 21 г.)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "17x46/teh1.png"
                            ],
                            [
                                "name" => "Штамп Прошел предрейсовый контроль техсостояния №8 (макет 21 г.)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "17x46/teh2.png"
                            ],
                            [
                                "name" => "Штамп Выпуск на линию разрешен №9 (макет 21 г.)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "17x46/teh3.png"
                            ],
                            [
                                "name" => "Штамп Автомобиль технически исправен №10 (макет 21 г.)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "17x46/teh4.png"
                            ],
                            [
                                "name" => "Штамп Контроль техсостояния, возврат с линии №11 (макет 21 г.)",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "17x46/vtex1.png"
                            ],

                        ];
						?>
                        <style>
                            .big_imp .item_wrapper .img_wrap {
                                max-width:100%;
                                display:flex;
                                flex:1;
                            }
                            .big_imp .item_wrapper {
                                flex-basis:25%
                            }
                            .big_imp .item_wrapper:not(:nth-child(6n)) {
                                margin-right: 0
                            }
                            @media screen and (max-width: 800px) {
                                .big_imp .item_wrapper {
                                    flex-basis:33%
                                }
                            }

                            @media screen and (max-width: 600px) {
                                .big_imp .item_wrapper {
                                    flex-basis: 50%
                                }
                            }

                        </style>
                        <div class="imprint_container">
                            <div class="item_container big_imp" id="big_imp_first">
                                <? outputItem('imprint', $imp_17x46, '/media/img/stamps/stamp/putevyye_listy/') ?>
                            </div>
                            <div class="item_container big_imp" id="big_imp_second" style="display: none">
                                <? outputItem('imprint', $imp_21x57, '/media/img/stamps/stamp/putevyye_listy/') ?>
                            </div>
                        </div>
						<div class="item_container imprint_container" style="display:none;">
							<? outputItem('imprint', $imp, '/media/img/stamps/stamp/putevyye_listy/') ?>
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
                        <div class="item_container osnastka_container" style="display:none;">
                            <?
                            $pocket = [
                                'colop_c40',
                                'shiny-S-844',
                                'standart_stamp',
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
        <script>
            assignTabsTheirBlocks('osn_tabs', 'osnastka_container', 'tab_active');
            assignTabsTheirBlocks('imp_tabs', 'imprint_container', 'tab_active');
        </script>
	</article>
</main>
<? include_once('../php-templates/footer.php') ?>
</body>
</html>